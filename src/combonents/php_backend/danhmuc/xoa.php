<?php 
include("../config/connectdb.php");
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');
// Lấy dữ liệu từ reactjs khi bấm vào xóa
$data = json_decode(file_get_contents('php://input'), true);

if(isset($data['id_danhmuc'])){
    // Gán ID
    $id_danhmuc=$data['id_danhmuc'];
    $checksql="SELECT COUNT(*)  as total from sanpham where id_danhmuc=?";
    $checkstmt=$conn->prepare($checksql);
    $checkstmt->execute([$id_danhmuc]);
    $result = $checkstmt->fetch(PDO::FETCH_ASSOC);

    if ($result['total'] > 0) {
        echo json_encode([
            'success' => false, 
            'message' => 'Không thể xóa danh mục vì đã tồn tại sản phẩm liên kết.'
        ]);
        exit;
    }
    $sqlxoa="DELETE from danhmuc  where id_danhmuc='".$id_danhmuc."'";

    $stmt=$conn->prepare($sqlxoa);
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Xóa danh mục thành công']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Không thể xóa danh mục']);
    }
} 
else{
    echo json_encode(['success' => false, 'message' => 'Không thể xóa danh mục']);
}
?>