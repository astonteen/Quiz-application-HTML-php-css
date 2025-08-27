let btn = document.querySelector("#Qbtn");
let quote = document.querySelector(".quote");
let writer = document.querySelector(".writer");

btn.addEventListener("click", function() {
    // Make an AJAX request to getquote.php
    fetch('getquote.php')
        .then(response => response.json())
        .then(data => {
            // Update the HTML with the fetched quote and author
            if (data.quotes && data.authors) {
                quote.innerHTML = data.quotes;
                writer.innerHTML = "– " + data.authors;
            } else {
                quote.innerHTML = "No quote found.";
                writer.innerHTML = "";
            }
        })
        .catch(error => {
            console.error('Error fetching quote:', error);
            quote.innerHTML = "An error occurred.";
            writer.innerHTML = "";
        });
});
