<?php
include "models/RolesModel.php";

class RolesController extends Controller
{
    use RolesModel;

    public function __construct()
    {
        $this->authentication();
    }

    // Danh sách vai trò
    public function index()
    {
        $roles = $this->getAllRoles();
        $this->loadView("RolesView.php", ["roles" => $roles]);
    }

    // Hiển thị form thêm
    public function create()
    {
        $this->loadView("RolesCreateView.php");
    }

    // Xử lý thêm
    public function store()
    {
        $name = $_POST["name"] ?? "";
        $description = $_POST["description"] ?? "";

        if ($name != "") {
            $this->createRole($name, $description);
        }
        header("location:index.php?controller=roles");
    }

    // Form sửa
    public function edit()
    {
        $id = $_GET["id"] ?? 0;
        $record = $this->getRole($id);
        $this->loadView("RolesUpdateView.php", ["record" => $record]);
    }

    // Xử lý sửa
    public function update()
    {
        $id = $_GET["id"] ?? 0;
        $name = $_POST["name"] ?? "";
        $description = $_POST["description"] ?? "";

        if ($id > 0 && $name != "") {
            $this->updateRole($id, $name, $description);
        }
        header("location:index.php?controller=roles");
    }

    // Xóa vai trò
    public function delete()
    {
        $id = $_GET["id"] ?? 0;
        if ($id > 0) {
            $this->deleteRole($id);
        }
        header("location:index.php?controller=roles");
    }

    // Giao diện phân quyền
    public function permissions()
    {
        $id = $_GET["id"] ?? 0;
        $role = $this->getRole($id);
        $permissions = $this->getAllPermissions();
        $rolePermissions = $this->getPermissionsByRole($id);

        $this->loadView("PermissionView.php", [
            "role" => $role,
            "permissions" => $permissions,
            "rolePermissions" => $rolePermissions
        ]);
    }

    // Cập nhật quyền
    public function updatePermissions()
    {
        $role_id = $_POST["role_id"] ?? 0;
        $permissions = $_POST["permissions"] ?? [];
        $this->updateRolePermissions($role_id, $permissions);
        header("location:index.php?controller=roles");
    }
}
