<?php
header("Content-Type: application/json");

$method = $_SERVER['REQUEST_METHOD'];
$data = json_decode(file_get_contents("php://input"), true);
$items = json_decode(file_get_contents("items.json"), true) ?: [];

switch ($method) {
    case 'GET':
        echo json_encode($items);
        break;

    case 'POST':
        $new_item = [
            'id' => uniqid(),
            'name' => $data['name'],
            'quantity' => $data['quantity']
        ];
        $items[] = $new_item;
        file_put_contents("items.json", json_encode($items));
        echo json_encode($new_item);
        break;

    case 'PUT':
        $updated = false;
        foreach ($items as &$item) {
            if ($item['id'] === $data['id']) {
                $item['name'] = $data['name'];
                $item['quantity'] = $data['quantity'];
                $updated = true;
                break;
            }
        }
        if ($updated) {
            file_put_contents("items.json", json_encode($items));
            echo json_encode(['message' => 'Item updated', 'items' => $items]);
        } else {
            echo json_encode(['message' => 'Item not found']);
        }
        break;

    case 'DELETE':
        $items = array_filter($items, function($item) use ($data) {
            return $item['id'] !== $data['id'];
        });
        file_put_contents("items.json", json_encode(array_values($items)));
        echo json_encode(['message' => 'Item deleted', 'items' => $items]);
        break;

    default:
        echo json_encode(['message' => 'Method not supported']);
        break;
}
?>
