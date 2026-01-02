document.getElementById("createTripForm").addEventListener("submit", function(e) {
    e.preventDefault(); // Stop the default refresh

    // Get form data
    let formData = new FormData(this);

    // You can send it to the backend using fetch()
    fetch("save_trip.php", {
        method: "POST",
        body: formData
    })
    .then(response => response.text())
    .then(data => {
        console.log(data);
        // Redirect after save
        window.location.href = "trip.php";
    })
    .catch(error => console.error(error));
});
