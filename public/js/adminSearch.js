document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('adminBookSearchForm');
    const searchBar = document.getElementById('adminBookSearchbar');
    const bookResultsContainer = document.getElementById('adminBookSearchResults');
    let booksToInclude = document.querySelector('input[name="booksToInclude"]:checked').value;
    const paginationContainer = document.getElementById('paginationContainer');
    fetchAdminBookAll(booksToInclude, 1);

    form.addEventListener('submit',function(e) {
        e.preventDefault();

        const query = searchBar.value.trim();

        if (query.length > 0) {
            booksToInclude = document.querySelector('input[name="booksToInclude"]:checked').value;
            fetchAdminBookSearchResults(query,booksToInclude);
        } else {
            booksToInclude = document.querySelector('input[name="booksToInclude"]:checked').value;
            fetchAdminBookAll(booksToInclude);
        }
    });

    function fetchAdminBookSearchResults(query, booksToInclude, page=1){
        if (query.length === 0){
            return fetchAdminBookAll(booksToInclude,page);
        }
        const data = new FormData();
        data.append('adminQuery', query);
        data.append('booksToInclude', booksToInclude);
        data.append('page',page);
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        fetch('/admin-book-search', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
            },
            body: data, // Send form data as the body of the request
        })
        .then(response => response.json())
        .then(data => {
            updateBookSearchResults(data); // Handle the response
            updatePagination(data);
        })
        .catch(error => {
            console.error('Error fetching search results:', error); // Handle any errors
        });
    }

    function fetchAdminBookAll(booksToInclude, page=1){
        const data = new FormData();
        data.append('booksToInclude', booksToInclude);
        data.append('page',page);
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        fetch('/admin-book-list', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
            },
            body: data, // Send form data as the body of the request
        })
        .then(response => response.json())
        .then(data => {
            updateBookSearchResults(data); // Handle the response
            updatePagination(data);
        })
        .catch(error => {
            console.error('Error fetching search results:', error); // Handle any errors
        });
    }


    function updateBookSearchResults(data) {
        bookResultsContainer.innerHTML = ''; // Clear previous results
        if (data.data.length === 0) {
            bookResultsContainer.innerHTML = "<section class='centerMenu'><h2>No results found</h3></section>";
            return;
        }
        data.data.forEach(book => {
            // Create the <a> element to wrap the article
            const link = document.createElement('a');
            link.href = `/books/${book.id}`; // Set the href attribute dynamically
            link.classList.add('book-link'); // Optionally add a class for styling
        
            // Create the <article> container for the book details
            const resultItemContainer = document.createElement('article');
            resultItemContainer.classList.add('compact-book');
        
            // Create and append the title element
            const title = document.createElement('h4');
            title.textContent = book.title;
            resultItemContainer.appendChild(title);
        
            // Create and append the ISBN element
            const isbn = document.createElement('p');
            isbn.textContent = "ISBN: " + book.isbn;
            resultItemContainer.appendChild(isbn);
        
            // Create and append the stock element
            const stock = document.createElement('p');
            stock.textContent = "Stock: " + book.stock;
            resultItemContainer.appendChild(stock);
        
            // Append the article to the <a> tag
            link.appendChild(resultItemContainer);
        
            // Finally, append the <a> to the results container
            bookResultsContainer.appendChild(link);
        });
    }
    
    function updatePagination(data) {
        paginationContainer.innerHTML = ''; // Clear previous pagination links
        
        // Check if there are pages to paginate through
        if (data.last_page > 1) {
            const paginationFragment = document.createDocumentFragment();
    
            // Add a "Previous" link if we're not on the first page
            if (data.current_page > 1) {
                const prevLink = document.createElement('a');
                prevLink.href = "#";
                prevLink.textContent = "Previous";
                prevLink.setAttribute('aria-label', 'Previous Page');
                prevLink.addEventListener('click', function(e) {
                    e.preventDefault();
                    fetchAdminBookSearchResults(searchBar.value.trim(), document.querySelector('input[name="booksToInclude"]:checked').value, data.current_page - 1);
                });
                paginationFragment.appendChild(prevLink);
            }
    
            // Define the range of pages to display (e.g., a range of 5 pages)
            const maxPagesToShow = 5;
            const halfRange = Math.floor(maxPagesToShow / 2);
            let startPage = Math.max(1, data.current_page - halfRange);
            let endPage = Math.min(data.last_page, data.current_page + halfRange);
    
            // If there are too few pages before the current page, adjust the start and end
            if (data.current_page - halfRange < 1) {
                endPage = Math.min(data.last_page, maxPagesToShow);
            }
    
            // If there are too few pages after the current page, adjust the start and end
            if (data.current_page + halfRange > data.last_page) {
                startPage = Math.max(1, data.last_page - maxPagesToShow + 1);
            }
    
            // Loop through the page range and create page number links
            for (let i = startPage; i <= endPage; i++) {
                const pageLink = document.createElement('a');
                pageLink.href = "#";
                pageLink.textContent = i;
    
                // Highlight the current page
                if (i === data.current_page) {
                    pageLink.classList.add('current'); // Add a class for styling the current page
                }
    
                // Add click event to load the respective page
                pageLink.addEventListener('click', function(e) {
                    e.preventDefault();
                    fetchAdminBookSearchResults(searchBar.value.trim(), document.querySelector('input[name="booksToInclude"]:checked').value, i);
                });
    
                paginationFragment.appendChild(pageLink);
            }
    
            // Add an ellipsis if there are pages not shown (previous or next)
            if (startPage > 1) {
                const ellipsisPrev = document.createElement('span');
                ellipsisPrev.textContent = '...';
                paginationFragment.insertBefore(ellipsisPrev, paginationFragment.firstChild);
            }
            if (endPage < data.last_page) {
                const ellipsisNext = document.createElement('span');
                ellipsisNext.textContent = '...';
                paginationFragment.appendChild(ellipsisNext);
            }
    
            // Add a "Next" link if we're not on the last page
            if (data.current_page < data.last_page) {
                const nextLink = document.createElement('a');
                nextLink.href = "#";
                nextLink.textContent = "Next";
                nextLink.setAttribute('aria-label', 'Next Page');
                nextLink.addEventListener('click', function(e) {
                    e.preventDefault();
                    fetchAdminBookSearchResults(searchBar.value.trim(), document.querySelector('input[name="booksToInclude"]:checked').value, data.current_page + 1);
                });
                paginationFragment.appendChild(nextLink);
            }
    
            // Append all pagination links at once to avoid multiple DOM manipulations
            paginationContainer.appendChild(paginationFragment);
        }
    }
});