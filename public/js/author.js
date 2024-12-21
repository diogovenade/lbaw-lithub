document.addEventListener("DOMContentLoaded", function() {
    // Create the Scroll to Top button
    const scrollToTopBtn = document.createElement('button');
    scrollToTopBtn.textContent = '↑ Top';
    scrollToTopBtn.classList.add('scroll-to-top');
    document.body.appendChild(scrollToTopBtn);

    // Show the button after scrolling 100px
    window.onscroll = function() {
        if (document.body.scrollTop > 100 || document.documentElement.scrollTop > 100) {
            scrollToTopBtn.style.display = 'block';
        } else {
            scrollToTopBtn.style.display = 'none';
        }
    };

    // Scroll to the top when the button is clicked
    scrollToTopBtn.onclick = function() {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    };
});


document.addEventListener('DOMContentLoaded', function () {
    const alphabetLinks = document.querySelectorAll('.alphabet-link');
    
    alphabetLinks.forEach((link, index) => {
        link.addEventListener('mouseenter', () => {
            // Add hover effect to current and adjacent letters
            if (alphabetLinks[index - 1]) {
                alphabetLinks[index - 1].classList.add('adjacent-hover');
            }
            if (alphabetLinks[index + 1]) {
                alphabetLinks[index + 1].classList.add('adjacent-hover');
            }
        });
        
        link.addEventListener('mouseleave', () => {
            // Remove hover effect from adjacent letters
            if (alphabetLinks[index - 1]) {
                alphabetLinks[index - 1].classList.remove('adjacent-hover');
            }
            if (alphabetLinks[index + 1]) {
                alphabetLinks[index + 1].classList.remove('adjacent-hover');
            }
        });
    });
});
