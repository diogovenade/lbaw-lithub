document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('adminBookSearchForm');
    const searchBar = document.getElementById('adminBookSearchbar');
    const bookResultsContainer = document.getElementById('adminBookSearchResults');
    let booksToInclude = document.querySelector('input[name="booksToInclude"]:checked').value;
    let adminSearchType = document.getElementById('adminSearchType');
    const paginationContainer = document.getElementById('bookPaginationContainer');
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    fetchAdminBookAll(booksToInclude, 1);
    form.addEventListener('submit',function(e) {
        e.preventDefault();

        const query = searchBar.value.trim();
        if (adminSearchType.value === 'Books'){
            if (query.length > 0) {
                booksToInclude = document.querySelector('input[name="booksToInclude"]:checked').value;
                fetchAdminBookSearchResults(query,booksToInclude);
            } else {
                booksToInclude = document.querySelector('input[name="booksToInclude"]:checked').value;
                fetchAdminBookAll(booksToInclude);
            }
        } else if (adminSearchType.value === 'Authors') {
            if (query.length > 0) {
                fetchAdminAuthorSearchResults(query,booksToInclude);
            } else {
                alert("Please provide author name")
            }
        }
    });
    function fetchAdminAuthorSearchResults(query, page=1){
        if (query.length === 0){
            alert("Please provide author name")
        }
        const data = new FormData();
        data.append('adminQuery', query);
        data.append('page',page);
        fetch('/admin-author-search', {
            method: 'POST',
            body: data,
            headers: {
                'X-CSRF-Token': csrfToken
            }
        })
        .then(response => response.json())
        .then(data => {
            updateAuthorSearchResults(data); 
            updatePagination(data);
        })
        .catch(error => {
            console.error('Error fetching search results:', error);
        });
    }
    function fetchAdminBookSearchResults(query, booksToInclude, page=1){
        if (query.length === 0){
            return fetchAdminBookAll(booksToInclude,page);
        }
        const data = new FormData();
        data.append('adminQuery', query);
        data.append('booksToInclude', booksToInclude);
        data.append('page',page);
        fetch('/admin-book-search', {
            method: 'POST',
            body: data, 
            headers: {
                'X-CSRF-Token': csrfToken
            }
        })
        .then(response => response.json())
        .then(data => {
            updateBookSearchResults(data);
            updatePagination(data);
        })
        .catch(error => {
            console.error('Error fetching search results:', error);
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
            body: data,
        })
        .then(response => response.json())
        .then(data => {
            updateBookSearchResults(data);
            updatePagination(data);
        })
        .catch(error => {
            console.error('Error fetching search results:', error);
        });
    }
    function updateAuthorSearchResults(data) {
        bookResultsContainer.innerHTML = '';
        if (data.data.length === 0) {
            bookResultsContainer.innerHTML = `<section class='centerMenu'><h2>No Author found for: ${searchBar.value}</h3></section>??`;
            return;
        }
        data.data.forEach(author => {
            const link = document.createElement('a');
            link.href = `/editAuthor/${author.id}`; 
        
            const resultItemContainer = document.createElement('article');
            resultItemContainer.classList.add('compact-book');
        
            const name = document.createElement('h4');
            name.textContent = author.name;
            resultItemContainer.appendChild(name);
            
            const synopsis = document.createElement('p');
            synopsis.textContent = author.biography.slice(0,30) + "...";
            resultItemContainer.appendChild(synopsis);
            
            link.appendChild(resultItemContainer);
        
            bookResultsContainer.appendChild(link);
        });
    }
    function updateBookSearchResults(data) {
        bookResultsContainer.innerHTML = ''; 
        if (data.data.length === 0) {
            bookResultsContainer.innerHTML = `<section class='centerMenu'><h2>No Book found for: ${searchBar.value}</h3></section>`;
            return;
        }
        data.data.forEach(book => {
            const link = document.createElement('a');
            link.href = `/editBook/${book.id}`; 
        
            const resultItemContainer = document.createElement('article');
            resultItemContainer.classList.add('compact-book');
        
            const title = document.createElement('h4');
            title.textContent = book.title;
            resultItemContainer.appendChild(title);
        
            const isbn = document.createElement('p');
            isbn.textContent = "ISBN: " + book.isbn;
            resultItemContainer.appendChild(isbn);
        
            const stock = document.createElement('p');
            stock.textContent = "Stock: " + book.stock;
            resultItemContainer.appendChild(stock);
        
            link.appendChild(resultItemContainer);
        
            bookResultsContainer.appendChild(link);
        });
    }
    function updatePagination(data) {
        paginationContainer.innerHTML = '';
        
        if (data.last_page > 1) {
            const paginationFragment = document.createDocumentFragment();
    
            if (data.current_page > 1) {
                const prevLink = document.createElement('a');
                prevLink.href = "#";
                prevLink.textContent = "Previous";
                prevLink.setAttribute('aria-label', 'Previous Page');
                prevLink.addEventListener('click', function(e) {
                    e.preventDefault();
                    if (adminSearchType.value==='Books'){
                        fetchAdminBookSearchResults(searchBar.value.trim(), document.querySelector('input[name="booksToInclude"]:checked').value, data.current_page - 1);
                    }else{
                        fetchAdminAuthorSearchResults(searchBar.value.trim(),data.current_page - 1)
                    }
                });
                paginationFragment.appendChild(prevLink);
            }
    
            const maxPagesToShow = 5;
            const halfRange = Math.floor(maxPagesToShow / 2);
            let startPage = Math.max(1, data.current_page - halfRange);
            let endPage = Math.min(data.last_page, data.current_page + halfRange);
    
            if (data.current_page - halfRange < 1) {
                endPage = Math.min(data.last_page, maxPagesToShow);
            }
    
            if (data.current_page + halfRange > data.last_page) {
                startPage = Math.max(1, data.last_page - maxPagesToShow + 1);
            }
    
            for (let i = startPage; i <= endPage; i++) {
                const pageLink = document.createElement('a');
                pageLink.href = "#";
                pageLink.textContent = i;
    
                if (i === data.current_page) {
                    pageLink.classList.add('current');
                }
    
                pageLink.addEventListener('click', function(e) {
                    e.preventDefault();
                    if (adminSearchType.value === 'Books'){
                        fetchAdminBookSearchResults(searchBar.value.trim(), document.querySelector('input[name="booksToInclude"]:checked').value, i);
                    }else{
                        fetchAdminAuthorSearchResults(searchBar.value.trim(), i)
                    }
                });
    
                paginationFragment.appendChild(pageLink);
            }
    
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
    
            if (data.current_page < data.last_page) {
                const nextLink = document.createElement('a');
                nextLink.href = "#";
                nextLink.textContent = "Next";
                nextLink.setAttribute('aria-label', 'Next Page');
                nextLink.addEventListener('click', function(e) {
                    e.preventDefault();
                    if (adminSearchType.value === 'Books'){
                        fetchAdminBookSearchResults(searchBar.value.trim(), document.querySelector('input[name="booksToInclude"]:checked').value, data.current_page + 1);
                    }else{
                        fetchAdminAuthorSearchResults(searchBar.value.trim(), data.current_page + 1)
                    }
                });
                paginationFragment.appendChild(nextLink);
            }
    
            paginationContainer.appendChild(paginationFragment);
        }
    }
});