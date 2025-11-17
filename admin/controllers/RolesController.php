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

    public function create()
    {
        $action = "index.php?controller=roles&action=store";
        $this->loadView("RolesForm.php", ["action" => $action]);
    }

    // Xử lý thêm
    // Xử lý thêm
    public function store()
    {
        $name = $_POST["name"] ?? "";
        $description = $_POST["description"] ?? "";
        $status = $_POST["status"] ?? "Active"; // <-- thêm dòng này

        if ($name != "") {
            $this->createRole($name, $description, $status); // <-- truyền status vào model
        }
        header("location:index.php?controller=roles");
    }



    // Form sửa
    public function edit()
    {
        $id = $_GET["id"] ?? 0;
        $record = $this->getRole($id);
        $action = "index.php?controller=roles&action=update&id=$id";
        $this->loadView("RolesForm.php", ["record" => $record, "action" => $action]);
    }

    // Xử lý sửa
    // Xử lý sửa
    public function update()
    {
        $id = $_GET["id"] ?? 0;
        $name = $_POST["name"] ?? "";
        $description = $_POST["description"] ?? "";
        $status = $_POST["status"] ?? "Active"; // <-- thêm dòng này

        if ($id > 0 && $name != "") {
            $this->updateRole($id, $name, $description, $status); // <-- truyền status vào model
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
