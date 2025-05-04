<?php
include_once("../config.php");


if (isset($_GET['city'])) {
    $city = trim($_GET['city']);

    // Chuẩn hóa tên thành phố (loại bỏ tiền tố "Thành phố", "Tỉnh", v.v.)
    $city = preg_replace('/^(Thành phố|Tỉnh)\s+/u', '', $city);

    $postal_codes = [
        "Hà Nội" => "100000",
        "Hồ Chí Minh" => "700000",
        "Đà Nẵng" => "550000",
        "Hải Phòng" => "180000",
        "Cần Thơ" => "900000",
        "An Giang" => "880000",
        "Bà Rịa - Vũng Tàu" => "790000",
        "Bắc Giang" => "230000",
        "Bắc Kạn" => "260000",
        "Bạc Liêu" => "970000",
        "Bắc Ninh" => "160000",
        "Bến Tre" => "860000",
        "Bình Định" => "820000",
        "Bình Dương" => "750000",
        "Bình Phước" => "830000", // Sửa mã đúng
        "Bình Thuận" => "800000",
        "Cà Mau" => "980000",
        "Cao Bằng" => "270000",
        "Đắk Lắk" => "630000",
        "Đắk Nông" => "640000",
        "Điện Biên" => "380000",
        "Đồng Nai" => "760000",
        "Đồng Tháp" => "870000",
        "Gia Lai" => "600000",
        "Hà Giang" => "310000",
        "Hà Nam" => "400000",
        "Hà Tĩnh" => "480000",
        "Hải Dương" => "170000",
        "Hậu Giang" => "910000", // Đã có, mã đúng
        "Hòa Bình" => "350000",
        "Hưng Yên" => "390000",
        "Khánh Hòa" => "650000",
        "Kiên Giang" => "920000",
        "Kon Tum" => "580000",
        "Lai Châu" => "390000", // Sửa mã đúng
        "Lâm Đồng" => "670000",
        "Lạng Sơn" => "240000",
        "Lào Cai" => "330000",
        "Long An" => "850000",
        "Nam Định" => "420000",
        "Nghệ An" => "460000",
        "Ninh Bình" => "430000",
        "Ninh Thuận" => "660000",
        "Phú Thọ" => "290000",
        "Phú Yên" => "620000",
        "Quảng Bình" => "510000",
        "Quảng Nam" => "560000",
        "Quảng Ngãi" => "570000",
        "Quảng Ninh" => "200000",
        "Quảng Trị" => "520000",
        "Sóc Trăng" => "950000",
        "Sơn La" => "360000",
        "Tây Ninh" => "840000",
        "Thái Bình" => "410000",
        "Thái Nguyên" => "250000",
        "Thanh Hóa" => "440000",
        "Thừa Thiên Huế" => "530000",
        "Tiền Giang" => "860000",
        "Trà Vinh" => "940000",
        "Tuyên Quang" => "300000",
        "Vĩnh Long" => "890000",
        "Vĩnh Phúc" => "280000",
        "Yên Bái" => "320000"
    ];

    $postal_code = $postal_codes[$city] ?? "Unknown";
    echo json_encode(['postal_code' => $postal_code]);
    exit;
}
?>