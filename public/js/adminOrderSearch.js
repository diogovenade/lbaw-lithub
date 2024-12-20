const Orderform = document.getElementById('adminOrderSearchForm');
const OrderSearchBar = document.getElementById('adminOrderSearchbar');
let ordersToIncludeSelect = document.getElementById('orderType');
const orderResultsContainer = document.getElementById('adminOrderSearchResults');
const orderPaginationContainer = document.getElementById('orderPaginationContainer');


Orderform.addEventListener('submit', function(e){
    e.preventDefault();
    const ordersToInclude = ordersToIncludeSelect.value;

    handleSearch(ordersToInclude)
    
});

async function handleSearch(ordersToInclude, page=1) {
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

    orders.forEach(order =>{
        const orderCard = document.createElement('article');
        orderCard.classList.add('orderCard');
        const userData = document.createElement('div');
        const orderData = document.createElement('div');
        const changeOption = document.createElement('div');

        userData.innerHTML = `<span>User: ${order.user.name}</span><br><span>Email:${order.user.email}</span>`;
        orderData.innerHTML = `<strong><span>Total:${order.amount}</span></strong>`

        if (order.status === 'Delivered'){
            console.log(order);
            changeOption.innerHTML = `<strong><span>Delivered on:${order.delivery_date}</span></strong>`
        }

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

        const OrderCsrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        try {
        const response = await fetch('/admin-order-search', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': OrderCsrfToken,
            },
            body: data,
        });
        return await response.json();
    } catch (error) {
        console.error('Error fetching search results:', error);
    }
}

function handlePagination() {
    document.querySelectorAll('.page-link').forEach(link => {
        link.addEventListener('click', function(event) {
            event.preventDefault(); // Prevent default link click behavior
            const ordersToInclude = ordersToIncludeSelect.value;

            const page = new URL(this.href).searchParams.get("page"); // Get the page number from the data-page attribute
            if (page){
                handleSearch(ordersToInclude, page); // Call function to fetch orders for the selected page
            }
        });
    });
}