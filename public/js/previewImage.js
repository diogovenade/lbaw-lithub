// Give a preview to the author img 
function updateAuthorImage(e) {

    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const imgElement = document.getElementById('authorImage'); // Find the image element
            imgElement.src = e.target.result; // Set the image source to the file's data URL
        };
        reader.readAsDataURL(file); // Read the file as a data URL
    }
}

// Give a preview to the book img 
function updateBookImage(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader(); 
        reader.onload = function(e) {
            const imgElement = document.getElementById('bookImage'); // Find the image element
            imgElement.src = e.target.result; // Set the image source to the file's data URL
        };
        reader.readAsDataURL(file); // Read the file as a data URL
    }
}