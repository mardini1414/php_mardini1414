<?php

function getConnection()
{
    $mysqli = new mysqli("127.0.0.1", "root", "root", "testdb");
    if ($mysqli->connect_errno) {
        die("Koneksi gagal: " . $mysqli->connect_error);
    }
    return $mysqli;
}

function getPersonsWithHobi($search_name = '', $search_alamat = '', $search_hobi = '')
{
    $mysqli = getConnection();

    $sql = "
        SELECT 
            p.id,
            p.nama,
            p.alamat,
            GROUP_CONCAT(h.hobi SEPARATOR ', ') as hobi
        FROM person p
        LEFT JOIN hobi h ON p.id = h.person_id
        WHERE (p.nama LIKE ? OR ? = '')
          AND (p.alamat LIKE ? OR ? = '')
          AND (h.hobi LIKE ? OR ? = '')
        GROUP BY p.id, p.nama, p.alamat
    ";

    $stmt = $mysqli->prepare($sql);


    $param_name = "%" . $search_name . "%";
    $param_alamat = "%" . $search_alamat . "%";
    $param_hobi = "%" . $search_hobi . "%";

    $stmt->bind_param(
        "ssssss",
        $param_name,
        $search_name,
        $param_alamat,
        $search_alamat,
        $param_hobi,
        $search_hobi
    );

    $stmt->execute();
    $result = $stmt->get_result();

    $data = [];
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }

    $stmt->close();
    $mysqli->close();

    return $data;
}
