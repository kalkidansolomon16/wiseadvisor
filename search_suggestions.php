<?php
include_once '_m.class/cl_queries.php';
$q = new CL_QUERIES();
if (isset($_GET['q'])) {
    $searchTerm = trim($_GET['q']);
    $results = $q->search_providers($searchTerm);

    foreach ($results as &$hotel) {
        $hotel['cover_image'] = '_m.class/resize.php?src=_m.class/' . $hotel['cover_image'] ;
    }
    echo json_encode($results);
}

?>
