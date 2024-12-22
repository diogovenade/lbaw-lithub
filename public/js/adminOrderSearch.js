const Orderform = document.getElementById('adminOrderSearchForm');
const OrderSearchBar = document.getElementById('adminOrderSearchbar');
const orderResultsContainer = document.getElementById('adminOrderSearchResults');
const orderPaginationContainer = document.getElementById('orderPaginationContainer');
const ordercsrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

handleOrderSearch();


Orderform.addEventListener('submit', function(e){
    e.preventDefault();
    const ordersToInclude = document.querySelector('input[name="ordersToInclude"]:checked').value

    handleOrderSearch(ordersToInclude)
    
});

async function handleOrderSearch(ordersToInclude = 'All', page=1) {
    fetchOrders(ordersToInclude, page)
    .then(orders => {
        writeOrders(orders.orders);
        orderPaginationContainer.innerHTML = orders.pagination;
        handlePagination();
    })
    .catch(error => {
        console.error('Error handling orders:', error);
    });
}

async function writeOrders(orders) {
    orderResultsContainer.innerHTML = '';
    if (!orders || orders.length === 0) {
        orderResultsContainer.innerHTML = '<div class="centerMenu">No orders found.</div>';
        return;
    }
    orders.forEach(order =>{
        const orderCard = document.createElement('article');
        orderCard.classList.add('orderCard');
        const userData = document.createElement('div');
        const orderData = document.createElement('div');
        const changeOption = document.createElement('div');
        changeOption.classList.add('order-actions');

        userData.innerHTML = `<span>User: ${order.user.name}</span><br><span>Email: ${order.user.email}</span>`;
        orderData.innerHTML = `<span>Total: ${order.amount}€<br></span> <strong><span>Ordered on: ${order.created_at}</span></strong>`

        const form = document.createElement("form");
        form.method = "POST";
        form.action = "";
        form.innerHTML += `<input type="hidden" name=order_id value=${order.id}>`
        const select = document.createElement("select");
        select.name = "orderStatus";
        const statuses = ["Pending", "Shipped", "Delivered", "Cancelled"];
        statuses.forEach(status => {
            const option = document.createElement("option");
            option.value = status;
            option.textContent = status;
            if (order.status === status) {
                option.selected = true;
            }
            select.appendChild(option);
        });
        
        form.appendChild(select);
        
        const button = document.createElement("button");
        button.type = "submit";
        button.textContent = "Confirm";
        form.appendChild(button);
        changeOption.appendChild(form);

        button.addEventListener('click', async function(e){
            e.preventDefault();

            const formData = new FormData(form);
            const requestData = {
                orderStatus: formData.get('orderStatus'),
                orderId: formData.get('order_id'),
            };
            fetch('/activeOrders/update', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest', //mark as AJAX
                    'X-CSRF-Token': ordercsrfToken

                },
                body: JSON.stringify(requestData),
            })
            .then(response => {
                if (response.ok) {
                    alert('Order updated successfully');
                }else{
                    alert('Could not update order');
                }
                const ordersToInclude = document.querySelector('input[name="ordersToInclude"]:checked').value

                handleOrderSearch(ordersToInclude); 
            });

        });

        orderCard.append(userData);
        orderCard.append(orderData);
        orderCard.append(changeOption);
        orderResultsContainer.append(orderCard)


    });

    
}

async function fetchOrders(ordersToInclude, page) {
        const data = new FormData();
        data.append('ordersToInclude', ordersToInclude);
        data.append('page',page)

        try {
        const response = await fetch('/admin-order-search', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': ordercsrfToken,
            },
            body: data,
        });
        return await response.json();
    } catch (error) {
        console.error('Error fetching search results:', error);
    }
}

function handlePagination() {
    document.querySelectorAll('#orderPaginationContainer .page-link').forEach(link => {
        link.addEventListener('click', function(event) {
            event.preventDefault(); // Prevent default link click behavior

            const usersToInclude = document.querySelector('input[name="ordersToInclude"]:checked').value

            if (this.textContent !== '...')
            {
            const page = new URL(this.href).searchParams.get("page"); // Get the page number from the data-page attribute
            handleOrderSearch(usersToInclude, page); // Call function to fetch orders for the selected page
            }
        });
    });
}