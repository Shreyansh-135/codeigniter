<!DOCTYPE html>
<html>
<head>
    <title>Users List - User Management System</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            margin: 0; 
            padding: 20px; 
            background-color: #f5f5f5; 
        }
        .container {
            max-width: 1000px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid #eee;
        }
        h2 { 
            color: #333; 
            margin: 0;
        }
        .header-actions {
            display: flex;
            gap: 10px;
            align-items: center;
        }
        .create-btn {
            background: #28a745;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 4px;
            font-weight: bold;
            font-size: 14px;
        }
        .create-btn:hover {
            background: #218838;
        }
        .logout-btn {
            background: #f44336;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 4px;
            font-weight: bold;
        }
        .logout-btn:hover {
            background: #d32f2f;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #f8f9fa;
            font-weight: bold;
            color: #333;
        }
        tr:hover {
            background-color: #f5f5f5;
        }
        .action-btn {
            padding: 6px 12px;
            text-decoration: none;
            border-radius: 4px;
            margin-right: 5px;
            font-size: 14px;
        }
        .edit-btn {
            background: #2196f3;
            color: white;
        }
        .edit-btn:hover {
            background: #1976d2;
        }
        .delete-btn {
            background: #f44336;
            color: white;
        }
        .delete-btn:hover {
            background: #d32f2f;
        }
        .welcome-message {
            color: #666;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Users List</h2>
            <div class="header-actions">
                <a href="/create" class="create-btn">+ Add New User</a>
                <a href="/logout" class="logout-btn">Logout</a>
            </div>
        </div>
        
        <div class="welcome-message">
            Welcome, <?= session()->get('username') ?>!
        </div>
        
        <?php if(session()->getFlashdata('success')): ?>
            <div class="success" style="color: #388e3c; background: #e8f5e8; padding: 10px; border-radius: 4px; margin-bottom: 20px; border: 1px solid #c8e6c9;">
                <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>
        
        <?php if(session()->getFlashdata('error')): ?>
            <div class="error" style="color: #d32f2f; background: #ffebee; padding: 10px; border-radius: 4px; margin-bottom: 20px; border: 1px solid #ffcdd2;">
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>
        
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Created At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($users as $user): ?>
                <tr>
                    <td><?= $user['id'] ?></td>
                    <td><?= $user['username'] ?></td>
                    <td><?= $user['email'] ?></td>
                    <td><?= date('M d, Y', strtotime($user['created_at'])) ?></td>
                    <td>
                        <a href="/edit/<?= $user['id'] ?>" class="action-btn edit-btn">Edit</a>
                        <?php if ($user['id'] != session()->get('user_id')): ?>
                            <a href="/delete/<?= $user['id'] ?>" class="action-btn delete-btn" onclick="return confirm('Are you sure you want to delete this user?')">Delete</a>
                        <?php else: ?>
                            <span class="action-btn" style="background: #6c757d; color: white; padding: 6px 12px; border-radius: 4px; font-size: 14px; cursor: not-allowed;">Current User</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
