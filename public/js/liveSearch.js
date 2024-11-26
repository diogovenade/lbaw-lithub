document.addEventListener('DOMContentLoaded', function () {
    const authorSearchInput = document.getElementById('authorSearchInput');
    const authorSelect = document.getElementById('authorSelect');
    let selectedAuthorsIds = [];
    const genresSearchInput = document.getElementById('genresSearchInput');
    const genresSelect = document.getElementById('genresSelect');
    let selectedGenresIds = [];

    // Make AJAX request
    function searchAuthors(authorName) {
        selectedAuthorsIds  = getSelectedAuthors();
        let selectedString = selectedAuthorsIds.join(',');
        fetch(`/api/api-search-authors?author=${authorName}&selected=${selectedString}`, {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
            }
        })
        .then(response => response.json())
        .then(data => {
            authorSelect.innerHTML = ''; // Clear current options

            // Populate select with the search results
            data.forEach(author => {
                const option = document.createElement('option');
                option.id = author.id; //TODO put image
                option.value=author.id;
                option.textContent = author.name;

                if (selectedAuthorsIds.includes(author.id.toString())) {
                    option.selected = true;
                }
                authorSelect.appendChild(option);
            });
            
        })
        .catch(error => {
            console.error('Error:', error);
        });
    }

    function searchGenres(genre) {
        selectedGenresIds  = getSelectedGenres();
        let selectedString = selectedGenresIds.join(',');
        fetch(`/api/api-search-genres?genre=${genre}&selected=${selectedString}`, {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
            }
        })
        .then(response => response.json())
        .then(data => {
            console.log(data);
            genresSelect.innerHTML = '';

            // Populate select with the search results
            data.forEach(genre => {
                const option = document.createElement('option');
                option.id = genre.id; //TODO put image
                option.value=genre.id;
                option.textContent = genre.name;

                if (selectedGenresIds.includes(genre.id.toString())) {
                    option.selected = true;
                }
                genresSelect.appendChild(option);
            });
            
        })
        .catch(error => {
            console.error('Error:', error);
        });
    }


    authorSearchInput.addEventListener('input', function () {
        const searchTerm = authorSearchInput.value.trim();
        if (searchTerm.length >= 2) {
            searchAuthors(searchTerm); 
        }
    });

    genresSearchInput.addEventListener('input',function () {
        const searchTerm = genresSearchInput.value.trim();
        if(searchTerm.length >= 2){
            searchGenres(searchTerm)
        }
    });

    function getSelectedAuthors() {
        const selectedOptions = [];
        const options = authorSelect.selectedOptions;

        for (let i = 0; i < options.length; i++) {
            selectedOptions.push(options[i].id.toString());
        }
        return selectedOptions;
    }

    function getSelectedGenres() {
        const selectedOptions = [];
        const options = genresSelect.selectedOptions;

        for (let i = 0; i < options.length; i++) {
            selectedOptions.push(options[i].id.toString());
        }
        return selectedOptions;
    }


    

});
