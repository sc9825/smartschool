import os
import re

base_dir = r"S:\smartschool"

roles = {
    "admin": {
        "dir": os.path.join(base_dir, "admin"),
        "key": "admin_user_id",
        "snippet": "if (isset($_SESSION['admin_user_id'])) { $_SESSION['user_id'] = $_SESSION['admin_user_id']; $_SESSION['login_id'] = $_SESSION['admin_login_id']; $_SESSION['user_type'] = 'admin'; $_SESSION['fullname'] = $_SESSION['admin_fullname']; }"
    },
    "teacher": {
        "dir": os.path.join(base_dir, "teacher"),
        "key": "teacher_user_id",
        "snippet": "if (isset($_SESSION['teacher_user_id'])) { $_SESSION['user_id'] = $_SESSION['teacher_user_id']; $_SESSION['login_id'] = $_SESSION['teacher_login_id']; $_SESSION['user_type'] = 'teacher'; $_SESSION['fullname'] = $_SESSION['teacher_fullname']; }"
    },
    "parent": {
        "dir": os.path.join(base_dir, "parent"),
        "key": "parent_user_id",
        "snippet": "if (isset($_SESSION['parent_user_id'])) { $_SESSION['user_id'] = $_SESSION['parent_user_id']; $_SESSION['login_id'] = $_SESSION['parent_login_id']; $_SESSION['user_type'] = 'parent'; $_SESSION['fullname'] = $_SESSION['parent_fullname']; }"
    }
}

updated_files = []

for role, conf in roles.items():
    target_dir = conf["dir"]
    key = conf["key"]
    snippet = conf["snippet"]

    for root, dirs, files in os.walk(target_dir):
        for f in files:
            if f.endswith(".php"):
                fpath = os.path.join(root, f)
                with open(fpath, "r", encoding="utf-8", errors="ignore") as fp:
                    content = fp.read()

                if "session_start();" in content and key not in content:
                    # Replace first occurrence of session_start();
                    new_content = content.replace("session_start();", f"session_start(); {snippet} ", 1)
                    with open(fpath, "w", encoding="utf-8") as fp:
                        fp.write(new_content)
                    updated_files.append((role, fpath))

print(f"Total files updated: {len(updated_files)}")
for role, fpath in updated_files:
    print(f"  [{role}] {fpath.replace(base_dir + os.sep, '')}")
