// AJAX Live Search using fetch()
const searchInput = document.getElementById('searchInput');
if (searchInput) {
    searchInput.addEventListener('keyup', function() {
        const query = this.value;
        
        fetch('search_ajax.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'query=' + encodeURIComponent(query)
        })
        .then(response => response.json())
        .then(data => {
            const resultsDiv = document.getElementById('searchResults');
            if (data.length > 0) {
                let html = '<div class="row">';
                data.forEach(service => {
                    html += `
                        <div class="col-md-4 mb-4">
                            <div class="card h-100 shadow">
                                ${service.image ? `<img src="uploads/${service.image}" class="card-img-top" alt="Service Image">` : '<img src="https://via.placeholder.com/300x200?text=No+Image" class="card-img-top">'}
                                <div class="card-body">
                                    <h5 class="card-title">${escapeHtml(service.title)}</h5>
                                    <p class="card-text">${escapeHtml(service.description).substring(0, 100)}...</p>
                                    <p class="card-text"><strong>Price:</strong> $${service.price}</p>
                                    <p class="card-text"><small>Posted by: ${escapeHtml(service.owner_name)}</small></p>
                                </div>
                            </div>
                        </div>
                    `;
                });
                html += '</div>';
                resultsDiv.innerHTML = html;
            } else {
                resultsDiv.innerHTML = '<div class="alert alert-warning">No services found.</div>';
            }
        })
        .catch(error => console.error('Error:', error));
    });
}

function escapeHtml(str) {
    return str.replace(/[&<>]/g, function(m) {
        if (m === '&') return '&amp;';
        if (m === '<') return '&lt;';
        if (m === '>') return '&gt;';
        return m;
    });
}