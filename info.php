<?php
header('Content-Type: application/json');
readfile('http://localhost:8080/geoserver/karhutla/wms?' . $_SERVER['QUERY_STRING']);