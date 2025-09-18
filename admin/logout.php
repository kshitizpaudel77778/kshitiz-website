## 🚀 Additional Files

### admin/logout.php
```php
<?php
require_once '../config/config.php';
session_destroy();
redirect('/admin/');
?>