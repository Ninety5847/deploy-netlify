<!doctype html>
<html lang="th"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Meditag</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link rel="stylesheet" href="profile.css">
<style>
:root{ --brand-1:#56CCF2; --brand-2:#2F80ED; }
body{ background: linear-gradient(120deg,var(--brand-2),var(--brand-1)) fixed; min-height:100vh; }
.profile-wrap{ max-width: 860px; margin: 80px auto; position:relative; }
.profile-card{ background:#fff; border-radius:28px; box-shadow:0 14px 60px rgba(0,0,0,.12); padding: 72px 24px 28px; text-align:center; position:relative; }
.avatar{ width: 120px; height:120px; border-radius:50%; object-fit:cover; position:absolute; left:50%; top:-60px; transform:translateX(-50%); border:6px solid #fff; box-shadow:0 8px 24px rgba(0,0,0,.15); background:#eaf4ff; display:flex; align-items:center; justify-content:center; font-weight:700; color:#2b4c7e; }
.name{ font-size:1.6rem; font-weight:700; color:#2b2b2b; }
.muted{ color:#6b778c; }
.pill{ background: linear-gradient(90deg,var(--brand-1),var(--brand-2)); color:#fff; border:none; border-radius:999px; padding:10px 20px; font-weight:600; box-shadow:0 8px 18px rgba(47,128,237,.35); }
.corner-icon{ position:absolute; top:14px; font-size:.95rem; color:#7aa7e0; }
.left-icon{ left:18px; } .right-icon{ right:18px; }

nav{
  height: 72px;                              
  background: linear-gradient(180deg,#2b306e 0%, #232857 100%);
  box-shadow: 0 4px 10px rgba(0,0,0,.25);
  display:flex; align-items:center;
  position: sticky; top:0; z-index:1000;    
}

nav .logo{
  height: 40px; width:auto; display:block;
  margin-left: 12px;
}

nav ul{
  list-style:none; margin:0; padding:0 16px;
  display:flex; align-items:center; gap:6px;
  height:100%; width:100%;
  justify-content:flex-end;                   
}

nav li{
  height:100%; display:flex; align-items:center;
}

nav a{
  height:100%; display:flex; align-items:center;
  padding:0 24px;
  color:#fff;
  font-size:18px;                             
  font-weight:500;
  text-decoration:none;
  transition:color .15s ease;
}


nav a:hover,
nav a.active{
  color:#9fe1ff;
}


.container{ margin-top: 22px; }
h1{ margin:6px 0 14px; text-align:center; font-size:24px; font-weight:700; color:#133a63; }

</style></head><body>
     <nav>
  <div class="logo">
      <img src="" alt="โลโก้" class="logo" >
    </div>
  <ul>
        <li><a href="../lebeling/index.php">กรอกฉลากยา</a></li>
    <li><a href="../test/index.php">ข้อมูลยา</a></li>
    <li><a href="../lebeling/history.php">ประวัติการสั่งยา</a></li>
    <li> <a href="../profile/profile.php">โปรไฟล์</a></li>
  </ul>
 </nav>
 