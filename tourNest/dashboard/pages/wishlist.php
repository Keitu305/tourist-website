<?php

if (!isset($_SESSION['user_id'])) {
    die("Please log in to view this page.");
}
?>

<div class="wishlist-container">
    <div class="wishlist-header">
        <i class="fas fa-star"></i>
        <h1>My Wishlist</h1>
    </div>

    <div class="wishlist-content">
        
        <div class="card">
            <h2>Add a Dream Destination</h2>
            <form id="add-wishlist-form">
                <div class="form-group">
                    <label for="place_name" class="form-label">Place Name</label>
                    <input type="text" id="place_name" name="place" class="form-input" placeholder="" required>
                </div>
                <div class="form-group">
                    <label for="location" class="form-label">Location / Country</label>
                    <input type="text" id="location" name="location" class="form-input" placeholder="" required>
                </div>
                <button type="submit" class="btn-primary">
                    <i class="fas fa-plus-circle"></i> Add to Wishlist
                </button>
            </form>
        </div>

        
        <div class="card">
            <h2>My Saved Places</h2>
            <div id="wishlist-items-container">
                
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('add-wishlist-form');
    const container = document.getElementById('wishlist-items-container');

    // Function to fetch and display wishlist items
    async function loadWishlist() {
        try {
            const response = await fetch('pages/profile_api.php?action=wishlist:list');
            const data = await response.json();

            if (data.success && data.items) {
                renderWishlist(data.items);
            } else {
                container.innerHTML = `<p>Error loading wishlist: ${data.message || 'Unknown error'}</p>`;
            }
        } catch (error) {
            console.error('Failed to load wishlist:', error);
            container.innerHTML = '<p>An error occurred while fetching your wishlist.</p>';
        }
    }

    // Rending the list of items
    function renderWishlist(items) {
        if (items.length === 0) {
            container.innerHTML = `
                <div class="empty-state">
                    <i class="fas fa-box-open"></i>
                    <p>Your wishlist is empty.</p>
                    <small>Add a destination using the form on the left.</small>
                </div>
            `;
            return;
        }

        const listHtml = items.map(item => `
            <div class="wishlist-item">
                <i class="fas fa-map-marker-alt wishlist-item-icon"></i>
                <div class="wishlist-item-details">
                    <h3>${escapeHTML(item.place_name)}</h3>
                    <p>${escapeHTML(item.location)}</p>
                </div>
            </div>
        `).join('');

        container.innerHTML = `<div class="wishlist-list">${listHtml}</div>`;
    }

    // Handle form submission to add a new item
    form.addEventListener('submit', async function(event) {
        event.preventDefault();
        const formData = new FormData(form);
        formData.append('action', 'wishlist:add');

        try {
            const response = await fetch('pages/profile_api.php', {
                method: 'POST',
                body: formData
            });
            const data = await response.json();

            if (data.success) {
                alert('Wishlist item added successfully!');
                form.reset();
                loadWishlist(); // Refresh the list
            } else {
                alert(`Error: ${data.message || 'Failed to add item.'}`);
            }
        } catch (error) {
            console.error('Failed to add wishlist item:', error);
            alert('An error occurred while adding the item.'+error);
        }
    });

    // secure utility to prevent XSS
    function escapeHTML(str) {
        const div = document.createElement('div');
        div.appendChild(document.createTextNode(str));
        return div.innerHTML;
    }

    // Initial load of the wishlist
    loadWishlist();
});
</script>
