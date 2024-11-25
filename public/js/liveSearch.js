document.addEventListener('DOMContentLoaded', function () {
    const authorSearchInput = document.getElementById('authorSearchInput');
    const authorSelect = document.getElementById('authorSelect');
    let selectedOptionsIds = [];
    // Make AJAX request
    function searchAuthors(authorName) {
        selectedOptionsIds  = getSelectedOptions();
        let selectedString = selectedOptionsIds.join(',');
        fetch(`/api/api-search-authors?author=${authorName}&selected=${selectedString}`, {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
            }
        })
        .then(response => response.json())
        .then(data => {
            authorSelect.innerHTML = ''; // Clear current options

            console.log(data);
            // Populate select with the search results
            data.forEach(author => {
                const option = document.createElement('option');
                option.id = author.id; //TODO put image
                option.value=author.id;
                option.textContent = author.name;

                if (selectedOptionsIds.includes(author.id.toString())) {
                    option.selected = true;
                }
                authorSelect.appendChild(option);
            });
            
        })
        .catch(error => {
            console.error('Error:', error);
        });
    }

    // Event listener for the input field
    authorSearchInput.addEventListener('input', function () {
        const searchTerm = authorSearchInput.value.trim();
        if (searchTerm.length >= 2) {
            searchAuthors(searchTerm); // Call AJAX search if term length is >= 2
        }
    });

    function getSelectedOptions() {
        const selectedOptions = [];
        const options = authorSelect.selectedOptions;

        for (let i = 0; i < options.length; i++) {
            selectedOptions.push(options[i].id.toString());
        }
        return selectedOptions;
    }
});
