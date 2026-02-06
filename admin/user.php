<?php
	include 'header.php';
?>
<style>
/* Body & container */
body {
    background: #e6f0ff;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    color: #2f4f7f;
}

.container {
    margin-top: 50px;
    margin-bottom: 50px;
}

/* Panel */
.panel {
    background: #f7fbff; 
    border-radius: 24px;
    padding: 30px;
    box-shadow: 0 15px 35px rgba(58,95,160,0.08);
    border: 1px solid #c7dbf5;
}

.panel-heading {
    background: transparent;
    border-bottom: none;
    margin-bottom: 20px;
}

.panel-heading h4 {
    color: #3a5fa0;
    font-weight: 700;
    font-size: 24px;
}

/* Table */
.table {
    border-radius: 15px;
    overflow: hidden;
    border: none;
    width: 100%;
    background: #eaf0ff;
}

.table th {
    background-color: #3a5fa0 !important;
    color: white !important;
    text-align: center;
    padding: 12px;
    font-weight: 600;
    letter-spacing: 0.5px;
}

.table td {
    text-align: center;
    padding: 12px;
    border-bottom: 1px solid #d6e4f8;
    color: #2f4f7f;
}

.table tbody tr:nth-child(even) td {
    background: #f0f5ff;
}

.table tbody tr:hover td {
    background: #dce7ff;
}

/* Buttons */
.btn {
    border-radius: 12px;
    font-weight: 600;
    transition: all 0.3s ease;
    border: none;
}

.btn-info { background: #3a5fa0; color: white; }
.btn-warning { background: #6ca0ff; color: white; }
.btn-danger { background: #fd397a; color: white; }

.btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    opacity: 0.9;
}

.pull-right {
    margin-bottom: 15px;
}

/* Tombol Edit & Hapus rounded pill */
.btn-sm {
    border-radius: 20px; /* pill */
    padding: 5px 12px;
    font-size: 14px;
    font-weight: 600;
}
</style>

<div class="container">
	<div class="panel">
		<div class="panel-heading">
			<h4>Data User</h4>
		</div>
		<div class="panel-body">
			<a href="user_tambah.php" class="btn btn-sm btn-info pull-right">Tambah</a>
			<br><br>
			<table class="table table-bordered table-striped">
				<tr>
					<th width="1%">No</th>
					<th>Username</th>
					<th>Password</th>
					<th>Nama</th>
					<th>Status</th>
					<th width="15%">OPSI</th>
				</tr>
				<?php
					include '../koneksi.php';
					$data = mysqli_query($koneksi,"SELECT * FROM user");
					$no =1;
					while ($d=mysqli_fetch_array($data)){
				?>
					<tr>
						<td><?php echo $no++; ?></td>
						<td><?php echo $d['username'];?></td>
						<td><?php echo $d['password'];?></td>
						<td><?php echo $d['user_nama'];?></td>
						<td><?php echo $d['user_status'];?></td>
						<td>
							<a href="user_edit.php?id=<?php echo $d['user_id']; ?>" class="btn btn-sm btn-info">Edit</a>
							<a href="user_hapus.php?id=<?php echo $d['user_id']; ?>" class="btn btn-sm btn-danger">Hapus</a>
						</td>
					</tr>
				<?php
					}
				?>
			</table>
		</div>
	</div>
</div>
