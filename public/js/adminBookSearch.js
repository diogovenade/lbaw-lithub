    const bookForm = document.getElementById('adminBookSearchForm');
    const bookSearchBar = document.getElementById('adminBookSearchbar');
    const bookResultsContainer = document.getElementById('adminBookSearchResults');
    let booksToInclude = document.querySelector('input[name="booksToInclude"]:checked').value;
    let adminSearchType = document.getElementById('adminSearchType');
    const bookPaginationContainer = document.getElementById('bookPaginationContainer');
    const BookcsrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    handleBookSearch();
    
    //Add form submition Event Listener
    bookForm.addEventListener('submit',function(e) {
        e.preventDefault();

        booksToInclude = document.querySelector('input[name="booksToInclude"]:checked').value;
        if (adminSearchType.value === 'Books'){
            handleBookSearch(booksToInclude);
        }else{
            handleAuthorSearch();
        }
    });

    async function handleBookSearch(booksToInclude = 'Visible', page=1) {
        query = bookSearchBar.value.trim();

        fetchBooks(query,booksToInclude, page)
        .then(books => {
            writeBooks(books.books);
            bookPaginationContainer.innerHTML = books.pagination;
            handleBookPagination();

        })
        .catch(error => {
            console.error('Error handling books:', error);
        });
    }

    async function handleAuthorSearch(page=1) {
        query = bookSearchBar.value.trim();
        fetchAuthors(query, page)
        .then(authors => {
            writeAuthors(authors.authors);
            bookPaginationContainer.innerHTML = authors.pagination;
            handleAuthorPagination();
        })
        .catch(error => {
            console.error('Error handling books:', error);
        });
    }

    //Get book search Results
    async function fetchBooks(query, booksToInclude, page=1){
        const data = new FormData();
        
        if (query.length === 0){
            query = ' ';
        }
        data.append('adminQuery', query);
        data.append('booksToInclude',booksToInclude);
        data.append('page',page);
        const response = await fetch('/admin-book-search', {
            method: 'POST',
            body: data,
            headers: {
                'X-CSRF-Token': BookcsrfToken
            }
            });
            return response.json();
        }

    //Get authors search Results
    async function fetchAuthors(query, page=1){
        if (query.length === 0){
            query = ' ';
        }
            const data = new FormData();
            data.append('adminQuery', query);
            data.append('page',page);

            const response = await fetch('/admin-author-search', {
                method: 'POST',
                body: data,
                headers: {
                    'X-CSRF-Token': BookcsrfToken
                }
            });
            return response.json();
    }

    //Writo the Authors to DOM
    function writeAuthors(authors) {
        bookResultsContainer.innerHTML = '';
        if (!authors || authors.length === 0) {
            bookResultsContainer.innerHTML = `<section class='centerMenu'><h2>No Author found for: ${bookSearchBar.value}</h3></section>`;
            return;
        }
        authors.forEach(author =>{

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

    //Writo the Books to DOM
    function writeBooks(books) {
        bookResultsContainer.innerHTML = ''; 
        if (!books || books.length === 0) {
            bookResultsContainer.innerHTML = `<section class='centerMenu'><h2>No Book found for: ${bookSearchBar.value}</h3></section>`;
            return;
        }

        books.forEach(book =>{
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

    //Update Pagination Links
    function handleBookPagination() {
        document.querySelectorAll('#bookPaginationContainer .page-link').forEach(link => {
            link.addEventListener('click', function(event) {
                event.preventDefault(); // Prevent default link click behavior
                const booksToInclude = document.querySelector('input[name="booksToInclude"]:checked').value;
    
                if (this.textContent !== '...')
                {
                    const page = new URL(this.href).searchParams.get("page"); // Get the page number from the data-page attribute
                    handleBookSearch(booksToInclude, page); // Call function to fetch orders for the selected page
                }
            });
        });
    }

    //Update Pagination Links
    function handleAuthorPagination() {
        document.querySelectorAll('#bookPaginationContainer .page-link').forEach(link => {
            link.addEventListener('click', function(event) {
                event.preventDefault(); // Prevent default link click behavior
    
                if (this.textContent !== '...')
                {
                    const page = new URL(this.href).searchParams.get("page"); // Get the page number from the data-page attribute
                    handleAuthorSearch(page); // Call function to fetch orders for the selected page
                }
            });
        });
    }
