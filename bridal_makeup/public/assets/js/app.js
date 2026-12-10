(function () {
    var search = document.getElementById('service-search');
    var results = document.getElementById('service-results');
    if (!search || !results) return;

    var timer;
    search.addEventListener('input', function () {
        clearTimeout(timer);
        var query = search.value;
        timer = setTimeout(function () {
            fetch('api/services.php?search=' + encodeURIComponent(query))
                .then(function (response) { return response.json(); })
                .then(function (payload) {
                    results.innerHTML = '';
                    payload.data.forEach(function (service) {
                        var card = document.createElement('article');
                        card.className = 'card';
                        card.innerHTML = '<h3></h3><p></p>';
                        card.querySelector('h3').textContent = service.name;
                        card.querySelector('p').textContent = Number(service.price).toLocaleString() + ' RWF · ' + service.duration_minutes + ' min';
                        results.appendChild(card);
                    });
                    if (!payload.data.length) results.innerHTML = '<p>No matching services.</p>';
                })
                .catch(function () { results.innerHTML = '<p>Search is temporarily unavailable.</p>'; });
        }, 250);
    });
}());
