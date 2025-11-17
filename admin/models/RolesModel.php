<?php
trait RolesModel
{
    // Lấy tất cả vai trò kèm số lượng quyền
    public function getAllRoles()
    {
        $conn = Connection::getInstance();
        $query = $conn->query("
        SELECT r.*,
            (SELECT COUNT(*) FROM role_permissions WHERE role_permissions.role_id = r.id) AS permission_count,
            (SELECT COUNT(*) FROM users WHERE users.role_id = r.id) AS user_count
        FROM roles r
        ORDER BY r.id DESC
    ");
        return $query->fetchAll(PDO::FETCH_OBJ);
    }


    public function getRole($id)
    {
        $conn = Connection::getInstance();
        $query = $conn->prepare("SELECT * FROM roles WHERE id = :id");
        $query->execute(["id" => $id]);
        return $query->fetch(PDO::FETCH_OBJ);
    }

    public function createRole($name, $description = "", $status = "Active")
    {
        $conn = Connection::getInstance();
        $query = $conn->prepare("INSERT INTO roles (name, description, status) VALUES (:name, :description, :status)");
        $query->execute([
            "name" => $name,
            "description" => $description,
            "status" => $status
        ]);
    }

    public function updateRole($id, $name, $description = "", $status = "Active")
    {
        $conn = Connection::getInstance();
        $query = $conn->prepare("UPDATE roles SET name = :name, description = :description, status = :status WHERE id = :id");
        $query->execute([
            "name" => $name,
            "description" => $description,
            "status" => $status,
            "id" => $id
        ]);
    }


    public function deleteRole($id)
    {
        $conn = Connection::getInstance();
        $query = $conn->prepare("DELETE FROM roles WHERE id = :id");
        $query->execute(["id" => $id]);
    }

    // Lấy tất cả các quyền trong hệ thống
    public function getAllPermissions()
    {
        $conn = Connection::getInstance();
        $query = $conn->query("SELECT * FROM permissions ORDER BY id ASC");
        return $query->fetchAll(PDO::FETCH_OBJ);
    }

    // Lấy danh sách quyền của vai trò
    public function getPermissionsByRole($role_id)
    {
        $conn = Connection::getInstance();
        $query = $conn->prepare("SELECT permission_id FROM role_permissions WHERE role_id = :role_id");
        $query->execute(["role_id" => $role_id]);
        return $query->fetchAll(PDO::FETCH_COLUMN);
    }

    // Cập nhật quyền
    public function updateRolePermissions($role_id, $permissions)
    {
        $conn = Connection::getInstance();
        $delete = $conn->prepare("DELETE FROM role_permissions WHERE role_id = :role_id");
        $delete->execute(["role_id" => $role_id]);

        if (!empty($permissions)) {
            $insert = $conn->prepare("INSERT INTO role_permissions (role_id, permission_id) VALUES (:role_id, :permission_id)");
            foreach ($permissions as $pid) {
                $insert->execute(["role_id" => $role_id, "permission_id" => $pid]);
            }
        }
    }
}
