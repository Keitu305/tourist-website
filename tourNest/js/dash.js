
let map;
let currentMarkers = []; 
let allSearchResults = []; 
const bulawayoCoords = { lat: -20.170668, lng: 28.557606 };


function getOverpassQueryForType(queryType) {
    switch (queryType) {
        case 'restaurant':
            return `
                node["amenity"~"restaurant|cafe|fast_food|bar|pub|food_court"];
                way["amenity"~"restaurant|cafe|fast_food|bar|pub|food_court"];
                relation["amenity"~"restaurant|cafe|fast_food|bar|pub|food_court"];
            `;
        case 'gas_station':
            return `
                node["amenity"="fuel"];
                way["amenity"="fuel"];
                relation["amenity"="fuel"];
                node["shop"="fuel"];
                way["shop"="fuel"];
            `;
        case 'lodging':
            return `
                node["tourism"~"hotel|motel|guest_house|hostel|chalet|apartment"];
                way["tourism"~"hotel|motel|guest_house|hostel|chalet|apartment"];
                relation["tourism"~"hotel|motel|guest_house|hostel|chalet|apartment"];
                node["amenity"="hotel"];
                way["amenity"="hotel"];
            `;
        case 'tourist_attraction':
            return `
                node["tourism"~"attraction|viewpoint|museum|gallery|zoo|theme_park"];
                way["tourism"~"attraction|viewpoint|museum|gallery|zoo|theme_park"];
                relation["tourism"~"attraction|viewpoint|museum|gallery|zoo|theme_park"];
                node["historic"~"monument|memorial|castle|ruins"];
                way["historic"~"monument|memorial|castle|ruins"];
            `;
        case 'shopping_mall':
            return `
                node["shop"~"mall|supermarket|department_store"];
                way["shop"~"mall|supermarket|department_store"];
                relation["shop"~"mall|supermarket|department_store"];
                node["amenity"~"marketplace|shopping_centre"];
                way["amenity"~"marketplace|shopping_centre"];
                relation["amenity"~"marketplace|shopping_centre"];
                way["landuse"="retail"];
                relation["landuse"="retail"];
            `;
        case 'bank':
            return `
                node["amenity"="bank"];
                way["amenity"="bank"];
                relation["amenity"="bank"];
                node["amenity"="atm"];
                way["amenity"="atm"];
            `;
        case 'hospital':
            return `
                node["amenity"~"hospital|clinic|doctors|pharmacy"];
                way["amenity"~"hospital|clinic|doctors|pharmacy"];
                relation["amenity"~"hospital|clinic|doctors|pharmacy"];
                node["healthcare"~"hospital|clinic|doctor"];
                way["healthcare"~"hospital|clinic|doctor"];
            `;
        case 'school':
            return `
                node["amenity"~"school|university|college|kindergarten"];
                way["amenity"~"school|university|college|kindergarten"];
                relation["amenity"~"school|university|college|kindergarten"];
            `;
        default:
            return '';
    }
}


function initMap() {
    if (map) {
        map.remove();
    }
    map = L.map('map').setView([bulawayoCoords.lat, bulawayoCoords.lng], 13);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    }).addTo(map);
    L.marker([bulawayoCoords.lat, bulawayoCoords.lng]).addTo(map)
        .bindPopup('<b>Bulawayo, Zimbabwe</b><br>The City of Kings.')
        .openPopup();
}


function showLoadingMessage(message) {
    const mapContainer = document.getElementById('map');
    let loadingDiv = document.getElementById('map-loading-overlay');
    if (!loadingDiv) {
        loadingDiv = document.createElement('div');
        loadingDiv.id = 'map-loading-overlay';
        loadingDiv.style.position = 'absolute';
        loadingDiv.style.top = '0';
        loadingDiv.style.left = '0';
        loadingDiv.style.width = '100%';
        loadingDiv.style.height = '100%';
        loadingDiv.style.backgroundColor = 'rgba(0, 0, 0, 0.7)';
        loadingDiv.style.color = 'white';
        loadingDiv.style.display = 'flex';
        loadingDiv.style.justifyContent = 'center';
        loadingDiv.style.alignItems = 'center';
        loadingDiv.style.zIndex = '1000';
        loadingDiv.style.fontSize = '18px';
        loadingDiv.innerHTML = `<div style="text-align: center;"><div style="margin-bottom: 10px;">${message}</div><div style="font-size: 14px;">Please wait...</div></div>`;
        mapContainer.style.position = 'relative';
        mapContainer.appendChild(loadingDiv);
    }
    loadingDiv.querySelector('div div').textContent = message;
    loadingDiv.style.display = 'flex';
}


function hideLoadingMessage() {
    const loadingDiv = document.getElementById('map-loading-overlay');
    if (loadingDiv) {
        loadingDiv.style.display = 'none';
    }
}


function displaySearchResults(results, searchType) {
    const resultsPanel = document.getElementById('search-results');
    const resultsTitle = document.getElementById('results-title');
    const resultsList = document.getElementById('results-list');
    
    resultsTitle.textContent = `${searchType.replace('_', ' ')} (${results.length} found)`;
    resultsList.innerHTML = '';
    
    if (results.length === 0) {
        resultsList.innerHTML = '<div class="no-results">No results found in this area</div>';
    } else {
        results.forEach((place, index) => {
            const resultItem = document.createElement('div');
            resultItem.className = 'result-item';
            resultItem.dataset.index = index;
            
            const placeName = place.tags.name || `${place.tags.amenity || place.tags.tourism || place.tags.shop || 'Unknown'} ${index + 1}`;
            const placeType = place.tags.amenity || place.tags.tourism || place.tags.shop || place.tags.healthcare || 'Location';
            const address = place.tags['addr:street'] ? `${place.tags['addr:street']}` : '';
            
            resultItem.innerHTML = `
                <div class="result-info">
                    <h5>${placeName}</h5>
                    <p class="result-type">${placeType}</p>
                    ${address ? `<p class="result-address">${address}</p>` : ''}
                </div>
                <div class="result-action">
                    <button class="view-btn" onclick="focusOnPlace(${index})">View</button>
                </div>
            `;
            
            resultsList.appendChild(resultItem);
        });
    }
    
    resultsPanel.style.display = 'block';
}


function focusOnPlace(index) {
    const place = allSearchResults[index];
    if (place) {
        const lat = place.center?.lat || place.lat;
        const lon = place.center?.lon || place.lon;
        
        if (lat && lon) {
            map.setView([lat, lon], 17);
            
            // Find and open the popup for this marker
            const marker = currentMarkers[index];
            if (marker) {
                marker.openPopup();
            }
        }
    }
}


async function performNearbySearch(queryType) {
    
    currentMarkers.forEach(marker => marker.remove());
    currentMarkers = [];
    allSearchResults = [];

    const overpassQueryPart = getOverpassQueryForType(queryType);
    if (!overpassQueryPart) {
        alert('Unknown feature type selected.');
        return;
    }

    // For now we searchng around Bulawayo
    const searchRadius = 0.1; // About 11km radius
    const bbox = `${bulawayoCoords.lat - searchRadius},${bulawayoCoords.lng - searchRadius},${bulawayoCoords.lat + searchRadius},${bulawayoCoords.lng + searchRadius}`;

    const query = `
        [out:json][timeout:30][bbox:${bbox}];
        (
          ${overpassQueryPart}
        );
        out center meta;
    `;
    
    const url = `https://overpass-api.de/api/interpreter?data=${encodeURIComponent(query)}`;
    // const url = `https://overpass.kumi.systems/api/interpreter?data=${encodeURIComponent(query)}`;
    //const url = `https://overpass.openstreetmap.fr/api/interpreter?data=${encodeURIComponent(query)}`;



    showLoadingMessage(`Searching for ${queryType.replace('_', ' ')}s...`);

    try {
        const response = await fetch(url);
        if (!response.ok) {
            throw new Error(`Overpass API responded with status: ${response.status}`);
        }
        const data = await response.json();

        if (data.elements && data.elements.length > 0) {
            allSearchResults = data.elements;
            
            
            data.elements.forEach((place, index) => createMarker(place, index));
            
            
            displaySearchResults(data.elements, queryType);
            
            
            const group = new L.featureGroup(currentMarkers);
            if (currentMarkers.length > 0) {
                map.fitBounds(group.getBounds().pad(0.1));
            }
        } else {
            displaySearchResults([], queryType);
        }
    } catch (error) {
        console.error('Overpass API search failed:', error);
        alert(`Error searching for places: ${error.message}. Please check the console for details and try again.`);
    } finally {
        hideLoadingMessage();
    }
}


function createMarker(place, index) {
    const lat = place.center?.lat || place.lat;
    const lon = place.center?.lon || place.lon;

    if (!lat || !lon) return;

    const marker = L.marker([lat, lon]).addTo(map);
    const placeName = place.tags.name || `Location ${index + 1}`;
    const placeType = place.tags.amenity || place.tags.tourism || place.tags.shop || place.tags.healthcare || '';
    const address = place.tags['addr:street'] ? `<br><small>${place.tags['addr:street']}</small>` : '';
    const phone = place.tags.phone ? `<br><small><i class="fas fa-phone"></i> ${place.tags.phone}</small>` : '';
    
    const popupContent = `
        <div style="min-width: 200px;">
            <strong>${placeName}</strong><br>
            <em>${placeType}</em>
            ${address}
            ${phone}
        </div>
    `;
    
    marker.bindPopup(popupContent);
    currentMarkers.push(marker);
}


document.addEventListener('DOMContentLoaded', function() {
    initMap();

    
    const featureCards = document.querySelectorAll('.feature-card');
    featureCards.forEach(card => {
        card.addEventListener('click', function() {
            const featureType = this.dataset.feature;
            if (featureType) {
                performNearbySearch(featureType);
            }
        });
    });

    
    document.getElementById('close-results').addEventListener('click', function() {
        document.getElementById('search-results').style.display = 'none';
    });
    
    
    const fullMapBtn = document.getElementById('view-full-map-btn');
    const mapWrapper = document.querySelector('.map-wrapper');
    if (fullMapBtn && mapWrapper) {
        fullMapBtn.addEventListener('click', function(e) {
            e.preventDefault(); 
            
            mapWrapper.classList.toggle('fullscreen');
            
            if (mapWrapper.classList.contains('fullscreen')) {
                this.textContent = 'Exit Full Screen';
            } else {
                this.textContent = 'View Full Map';
            }
            
            
            setTimeout(() => {
                map.invalidateSize();
            }, 100); 
        });
    }


    
    const activityItems = document.querySelectorAll('.tip-item');
    activityItems.forEach(item => {
        item.addEventListener('mouseenter', function() {
            this.style.transform = 'translateX(10px) scale(1.02)';
            this.style.transition = 'transform 0.3s ease';
        });
        
        item.addEventListener('mouseleave', function() {
            this.style.transform = 'translateX(0) scale(1)';
        });
    });
});
