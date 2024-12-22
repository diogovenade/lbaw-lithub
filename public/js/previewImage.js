function updateAuthorImage(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader(); // Create a FileReader to read the image file
        reader.onload = function(e) {
            const imgElement = document.getElementById('authorImage'); // Find the image element
            imgElement.src = e.target.result; // Set the image source to the file's data URL
        };
        reader.readAsDataURL(file); // Read the file as a data URL
    }
}

function updateBookImage(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader(); // Create a FileReader to read the image file
        reader.onload = function(e) {
            const imgElement = document.getElementById('bookImage'); // Find the image element
            imgElement.src = e.target.result; // Set the image source to the file's data URL
        };
        reader.readAsDataURL(file); // Read the file as a data URL
    }
}