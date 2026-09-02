<!-- Leaflet CSS -->
<link
    rel="stylesheet"
    href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

<!-- Routing CSS -->
<link
    rel="stylesheet"
    href="https://unpkg.com/leaflet-routing-machine/dist/leaflet-routing-machine.css" />

<!-- Leaflet -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<!-- Routing Machine -->
<script src="https://unpkg.com/leaflet-routing-machine/dist/leaflet-routing-machine.js"></script>
<script src="<?php echo get_template_directory_uri(); ?>/index.js"></script>

<?php get_header(); ?>

<main class="app-layout">
    <div id="map"></div>
    <aside class="sidebar">
        <!-- <div class="search-container">
            <input
                type="text"
                id="searchInput"
                class="search-input"
                placeholder="ここで検索">
        </div> -->
        <div class="filter-tags">
            <!-- <span class="tag">喫茶店</span> -->
            <span class="tag active">喫煙所</span>
        </div>
        <div
            class="locations-list"
            id="locationsList"></div>
    </aside>
</main>



<?php get_footer(); ?>