<?php
class Admin
{
    public $schema;
    public $conn;

    public function __construct($jsonPath, $conn)
    {
        $this->schema = json_decode(file_get_contents($jsonPath), true);
        $this->conn = $conn;
    }

    public function loginAuth($username, $password)
    {
        if (!empty($username) && !empty($password)) {

            $auth = $this->schema['_auth'];
            if ($auth['hash_type'] == 'md5') {

                $password = md5($password);
                $query = "SELECT * FROM {$auth['table']} WHERE {$auth['username']}='$username' AND {$auth['password']}='$password' LIMIT 1";
                $result = mysqli_query($this->conn, $query);

                if (mysqli_num_rows($result) == 1) {
                    return true;
                }

                return false;
            }
        }
    }

    public function renderDashboard(){
        include __DIR__ . '/../templates/dashboard.php';
    }

    public function getTableSchema($table)
    {
        return $this->schema[$table] ?? null;
    }

    public function renderForm($table, $mode = 'add', $data = [])
    {
        $schema = $this->getTableSchema($table);
        include __DIR__ . '/../templates/form.php';
    }

    public function renderManage($table)
    {
        $schema = $this->getTableSchema($table);
        include __DIR__ . '/../templates/manage.php';
    }

    public function slugify($text, string $divider = '-')
    {
        $text = preg_replace('~[^\pL\d]+~u', $divider, $text);
        $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
        $text = preg_replace('~[^-\w]+~', '', $text);
        $text = trim($text, $divider);
        $text = preg_replace('~-+~', $divider, $text);
        $text = strtolower($text);
        if (empty($text)) {
            return 'n-a';
        }

        return $text;
    }

    public function handleSave($table, $schema, $post, $files)
    {
        $fields = [];
        $values = [];

        foreach ($schema as $field => $props) {
            if (in_array($field, ['page', 'display', 'actions', 'page_name'])) continue;

            $type = $props['type'] ?? 'text';
            $value = '';

            if ($type === 'file') {
                if (!empty($files[$field]['name'])) {
                    $fileName = time() . '_' . basename($files[$field]['name']);
                    $uploadPath = $props['upload_path'] ?? 'uploads/';

                    if (!is_dir($uploadPath)) {
                        mkdir($uploadPath, 0755, true);
                    }

                    move_uploaded_file($files[$field]['tmp_name'], $uploadPath . $fileName);
                    $value = $fileName;
                }else{
                    $value = '';
                }
            } else {
                $value = $post[$field] ?? '';
                if(isset($props['is_slug']) && $props['is_slug'] === true){
                    $value = $this->slugify($post[$field]);
                }
                if($props['input'] === 'select' && $props['type'] === 'multiple'){
                    $value = implode(',', $post[$field]);
                }
            }

            $fields[] = "`$field`";
            $values[] = "'" . mysqli_real_escape_string($this->conn, $value) . "'";
        }

        $query = "INSERT INTO `$table` (" . implode(",", $fields) . ") VALUES (" . implode(",", $values) . ")";
        return mysqli_query($this->conn, $query);
    }


    public function handleUpdate($table, $schema, $post, $files, $prev)
    {
        $updates = [];
        $id = (int) $post['id'];

        foreach ($schema as $field => $props) {
            if (in_array($field, ['page', 'display', 'actions', 'page_name'])) continue;

            $type = $props['type'] ?? 'text';
            $value = '';

            if ($type === 'file') {
                if (!empty($files[$field]['name'])) {
                    $fileName = time() . '_' . basename($files[$field]['name']);
                    $uploadPath = $props['upload_path'] ?? '../uploads/';

                    if (!is_dir($uploadPath)) {
                        mkdir($uploadPath, 0755, true);
                    }

                    move_uploaded_file($files[$field]['tmp_name'], $uploadPath . $fileName);
                    unlink($uploadPath.$prev[$field]);
                    $value = $fileName;
                } else {
                    $value = $prev[$field] ?? '';
                }
            } else {
                $value = $post[$field] ?? '';
                if(isset($props['is_slug']) && $props['is_slug'] === true){
                    $value = $this->slugify($post[$field]);
                }
                if($props['input'] === 'select' && $props['type'] === 'multiple'){
                    $value = implode(',', $post[$field]);
                }
            }

            $updates[] = "`$field` = '" . mysqli_real_escape_string($this->conn, $value) . "'";
        }

        $query = "UPDATE `$table` SET " . implode(",", $updates) . " WHERE id = $id";
        return mysqli_query($this->conn, $query);
    }


    public function handleDelete($table, $id)
    {
        $id = (int) $id;
        $schema = $this->getTableSchema($table);
        foreach ($schema as $field => $props){
            if (in_array($field, ['page', 'display', 'actions', 'page_name'])) continue;
            if($props['type'] === 'file'){
                $prev = mysqli_fetch_assoc(mysqli_query($this->conn, "SELECT `$field` FROM `$table` WHERE id = $id LIMIT 1"));
                $uploadPath = $props['upload_path'] ?? '../uploads/';
                @unlink($uploadPath.$prev[$field]);
            }
        }
        $query = "DELETE FROM `$table` WHERE id = $id";
        return mysqli_query($this->conn, $query);
    }
    
    public function handleDeactivate($table, $ids)
    {
        $escapedIds = array_map('intval', $ids);
        $idList = implode(',', $escapedIds);
    
        $query = "UPDATE `$table` SET `status` = '0' WHERE `id` IN ($idList)";
        return mysqli_query($this->conn, $query);
    }
    
    public function handleActivate($table, $ids)
    {
        $escapedIds = array_map('intval', $ids);
        $idList = implode(',', $escapedIds);
    
        $query = "UPDATE `$table` SET `status` = '1' WHERE `id` IN ($idList)";
        return mysqli_query($this->conn, $query);
    }


    public function handleToggle($table, $col, $id)
    {
        $id = (int) $id;
        $query = "UPDATE `$table` SET `$col` = IF(`$col` = 1, 0, 1) WHERE id = $id";
        return mysqli_query($this->conn, $query);
    }
}
