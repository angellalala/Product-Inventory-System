document.addEventListener("DOMContentLoaded", function () {

    const searchInput = document.getElementById("search");
    const resultsBox = document.getElementById("searchResults");

    // Stop script if elements are missing
    if (!searchInput || !resultsBox) {
        return;
    }

    searchInput.addEventListener("keyup", function () {

        const query = this.value.trim();



        fetch("index.php?page=search&q=" + encodeURIComponent(query))
            .then(response => response.text())
            .then(data => {
                resultsBox.innerHTML = data;
            })
            .catch(error => {
                console.error("Search error:", error);
            });
    });
});
