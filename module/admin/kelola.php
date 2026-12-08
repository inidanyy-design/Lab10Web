<?php
Auth::requireRole("admin");
$user = Auth::user();
?>
<h2>Kelola Data (Khusus Admin)</h2>
<p>Halo Admin, <?= htmlspecialchars($user["nama"], ENT_QUOTES, "UTF-8") ?>.</p>
