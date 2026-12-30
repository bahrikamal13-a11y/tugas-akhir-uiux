<?php
declare(strict_types=1);
require __DIR__ . '/../config.php';
require_login();

$modules = [
    'surat_masuk' => [
        'title' => 'Surat Masuk',
        'fields' => [
            'nomor_surat' => ['label'=>'Nomor Surat','type'=>'text','required'=>true],
            'pengirim' => ['label'=>'Pengirim','type'=>'text','required'=>true],
            'unit_tujuan' => ['label'=>'Unit Tujuan','type'=>'text','required'=>true],
            'perihal' => ['label'=>'Perihal','type'=>'text','required'=>true],
            'isi_ringkas' => ['label'=>'Isi Ringkas','type'=>'textarea','required'=>false],
            'status' => ['label'=>'Status','type'=>'select','options'=>['Baru','Diproses','Selesai'],'required'=>true],
        ],
    ],
    'surat_keluar' => [
        'title' => 'Surat Keluar',
        'fields' => [
            'nomor_surat' => ['label'=>'Nomor Surat','type'=>'text','required'=>true],
            'tujuan' => ['label'=>'Tujuan','type'=>'text','required'=>true],
            'perihal' => ['label'=>'Perihal','type'=>'text','required'=>true],
            'status' => ['label'=>'Status','type'=>'select','options'=>['Draft','Persetujuan','Terkirim'],'required'=>true],
        ],
    ],
    'disposisi' => [
        'title' => 'Disposisi',
        'fields' => [
            'nomor_surat' => ['label'=>'Nomor Surat','type'=>'text','required'=>true],
            'ditujukan_kepada' => ['label'=>'Ditujukan Kepada','type'=>'text','required'=>true],
            'instruksi' => ['label'=>'Instruksi','type'=>'textarea','required'=>true],
            'status' => ['label'=>'Status','type'=>'select','options'=>['Diterima','Diproses','Selesai'],'required'=>true],
        ],
    ],
];

$module = (string)($_GET['module'] ?? 'surat_masuk');
if (!isset($modules[$module])) {
    $module = 'surat_masuk';
}
$config = $modules[$module];
$action = (string)($_POST['action'] ?? '');
$id = (int)($_POST['id'] ?? 0);

try {
    if ($action === 'create' || $action === 'update') {
        $data = [];
        foreach ($config['fields'] as $field => $meta) {
            $value = trim((string)($_POST[$field] ?? ''));
            if ($meta['required'] && $value === '') {
                throw new InvalidArgumentException($meta['label'] . ' wajib diisi.');
            }
            $data[$field] = $value !== '' ? $value : null;
        }
        if ($action === 'create') {
            $cols = implode(',', array_keys($data));
            $place = implode(',', array_map(fn($k) => ':' . $k, array_keys($data)));
            db()->prepare("INSERT INTO {$module} ({$cols}) VALUES ({$place})")->execute($data);
            flash('success', $config['title'] . ' berhasil ditambahkan.');
        } else {
            $sets = implode(',', array_map(fn($k) => "{$k} = :{$k}", array_keys($data)));
            $data['id'] = $id;
            db()->prepare("UPDATE {$module} SET {$sets} WHERE id = :id")->execute($data);
            flash('success', $config['title'] . ' berhasil diperbarui.');
        }
        header('Location: index.php?module=' . $module);
        exit;
    }
    if ($action === 'delete' && $id > 0) {
        db()->prepare("DELETE FROM {$module} WHERE id = :id")->execute(['id'=>$id]);
        flash('success', $config['title'] . ' berhasil dihapus.');
        header('Location: index.php?module=' . $module);
        exit;
    }

    $search = trim((string)($_GET['q'] ?? ''));
    $searchSql = '';
    $params = [];
    if ($search !== '') {
        $searchCols = array_keys($config['fields']);
        $clauses = array_map(fn($c) => "{$c} LIKE :q", $searchCols);
        $searchSql = ' WHERE ' . implode(' OR ', $clauses);
        $params['q'] = '%' . $search . '%';
    }
    $rows = db()->prepare("SELECT * FROM {$module}{$searchSql} ORDER BY id DESC");
    $rows->execute($params);
    $rows = $rows->fetchAll();
    $counts = [];
    foreach (array_keys($modules) as $m) {
        $counts[$m] = (int)db()->query("SELECT COUNT(*) FROM {$m}")->fetchColumn();
    }
} catch (Throwable $e) {
    $error = $e->getMessage();
    $rows = [];
    $counts = ['surat_masuk'=>0,'surat_keluar'=>0,'disposisi'=>0];
}

$flash = consume_flash();
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Admin SIMAS</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6/css/all.min.css">
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">
<nav class="main-header navbar navbar-expand navbar-white navbar-light">
<ul class="navbar-nav"><li class="nav-item"><a class="nav-link" data-widget="pushmenu" href="#"><i class="fas fa-bars"></i></a></li></ul>
<ul class="navbar-nav ml-auto"><li class="nav-item"><span class="nav-link"><?= htmlspecialchars($_SESSION['nama']) ?> (<?= htmlspecialchars($_SESSION['role']) ?>)</span></li><li class="nav-item"><a class="nav-link" href="../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li></ul>
</nav>
<aside class="main-sidebar sidebar-dark-primary elevation-4">
<a href="index.php" class="brand-link text-center"><span class="brand-text font-weight-light">SIMAS Admin</span></a>
<div class="sidebar"><nav><ul class="nav nav-pills nav-sidebar flex-column" role="menu">
<?php foreach ($modules as $key=>$m): ?>
<li class="nav-item"><a href="?module=<?= $key ?>" class="nav-link <?= $module === $key ? 'active':'' ?>"><i class="nav-icon fas fa-file-alt"></i><p><?= $m['title'] ?> <span class="badge badge-info right"><?= $counts[$key] ?></span></p></a></li>
<?php endforeach ?>
</ul></nav></div>
</aside>
<div class="content-wrapper">
<section class="content-header"><div class="container-fluid"><h1><?= $config['title'] ?></h1></div></section>
<section class="content"><div class="container-fluid">
<?php if ($flash): ?><div class="alert alert-<?= $flash['type'] ?>"><?= htmlspecialchars($flash['message']) ?></div><?php endif ?>
<?php if (!empty($error)): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif ?>
<div class="card"><div class="card-header"><h3 class="card-title">Daftar <?= $config['title'] ?></h3>
<form class="form-inline float-right" method="get"><input type="hidden" name="module" value="<?= $module ?>"><input class="form-control mr-2" name="q" value="<?= htmlspecialchars($search) ?>" placeholder="Cari data..."><button class="btn btn-primary"><i class="fas fa-search"></i> Cari</button></form></div>
<div class="card-body table-responsive p-0"><table class="table table-hover"><thead><tr><th>ID</th><?php foreach ($config['fields'] as $f=>$m): ?><th><?= $m['label'] ?></th><?php endforeach ?><th>Aksi</th></tr></thead><tbody>
<?php foreach ($rows as $row): ?><tr><td><?= $row['id'] ?></td><?php foreach ($config['fields'] as $f=>$m): ?><td><?= htmlspecialchars((string)($row[$f] ?? '')) ?></td><?php endforeach ?><td>
<button class="btn btn-sm btn-warning" onclick='editRow(<?= htmlspecialchars(json_encode($row), ENT_QUOTES) ?>)'><i class="fas fa-edit"></i></button>
<form method="post" class="d-inline" onsubmit="return confirm('Hapus data ini?')"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= $row['id'] ?>"><button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button></form></td></tr><?php endforeach ?>
<?php if (!$rows): ?><tr><td colspan="<?= count($config['fields'])+2 ?>" class="text-center">Tidak ada data.</td></tr><?php endif ?>
</tbody></table></div></div>
<div class="card card-primary"><div class="card-header"><h3 class="card-title" id="formTitle">Tambah <?= $config['title'] ?></h3></div>
<form method="post" id="crudForm"><input type="hidden" name="action" id="formAction" value="create"><input type="hidden" name="id" id="formId" value="0">
<div class="card-body"><div class="row"><?php foreach ($config['fields'] as $f=>$m): ?><div class="col-md-6 form-group"><label><?= $m['label'] ?></label>
<?php if ($m['type']==='textarea'): ?><textarea class="form-control" name="<?= $f ?>" id="field_<?= $f ?>" <?= $m['required']?'required':'' ?>></textarea>
<?php elseif ($m['type']==='select'): ?><select class="form-control" name="<?= $f ?>" id="field_<?= $f ?>" required><?php foreach ($m['options'] as $o): ?><option value="<?= $o ?>"><?= $o ?></option><?php endforeach ?></select>
<?php else: ?><input class="form-control" name="<?= $f ?>" id="field_<?= $f ?>" <?= $m['required']?'required':'' ?>><?php endif ?>
</div><?php endforeach ?></div></div><div class="card-footer"><button class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button><button type="button" class="btn btn-secondary" onclick="resetForm()">Reset</button></div></form></div>
</div></section></div></div>
<script src="https://cdn.jsdelivr.net/npm/jquery@3/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
<script>
function editRow(row){ document.getElementById('formAction').value='update'; document.getElementById('formId').value=row.id; document.getElementById('formTitle').textContent='Edit <?= $config['title'] ?>'; <?php foreach ($config['fields'] as $f=>$m): ?>document.getElementById('field_<?= $f ?>').value=row.<?= $f ?> ?? ''; <?php endforeach ?> window.scrollTo({top:document.body.scrollHeight,behavior:'smooth'});}
function resetForm(){ document.getElementById('crudForm').reset(); document.getElementById('formAction').value='create'; document.getElementById('formId').value='0'; document.getElementById('formTitle').textContent='Tambah <?= $config['title'] ?>';}
</script>
</body></html>
