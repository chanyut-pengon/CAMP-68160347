<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>โปรไฟล์ | ชาญยุทธ สมุทรเสน</title>
<link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Thai+Looped:wght@400;500;700&display=swap" rel="stylesheet">
<style>
  :root {
    color-scheme: light;
    --bg: #eef5f6;
    --card: #ffffff;
    --text: #1f3a44;
    --muted: #547079;
    --accent: #17727f;
    --soft: #dcedef;
  }
  @media (prefers-color-scheme: dark) {
    :root {
      color-scheme: dark;
      --bg: #10222a;
      --card: #172f39;
      --text: #e3f0f2;
      --muted: #a3bfc6;
      --accent: #6fc7d1;
      --soft: #213f4a;
    }
  }
  * { box-sizing: border-box; margin: 0; padding: 0; }
  body {
    font-family: "IBM Plex Sans Thai Looped", sans-serif;
    background: var(--bg);
    color: var(--text);
    line-height: 1.75;
    padding: 32px 16px;
  }
  main {
    max-width: 760px;
    margin: auto;
    background: var(--card);
    border-radius: 20px;
    overflow: hidden;
  }
  header {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 24px;
    padding: 36px;
    background: var(--soft);
  }
  .avatar {
    width: 110px;
    height: 110px;
    border-radius: 50%;
    background: var(--accent);
    color: var(--card);
    display: grid;
    place-items: center;
    font-size: 2.2rem;
    font-weight: 700;
    object-fit: cover;
  }
  h1 { font-size: 1.8rem; line-height: 1.4; }
  h2 { font-size: 1.2rem; color: var(--accent); margin-bottom: 14px; }
  section { padding: 28px 36px; border-bottom: 1px solid var(--soft); }
  section:last-child { border-bottom: none; }
  .info {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(130px, 1fr));
    gap: 16px;
  }
  .info dt { color: var(--muted); font-size: .9rem; }
  .info dd { font-weight: 500; font-size: 1.1rem; }
  .timeline { list-style: none; border-left: 3px solid var(--soft); }
  .timeline li { position: relative; padding: 0 0 20px 22px; }
  .timeline li:last-child { padding-bottom: 0; }
  .timeline li::before {
    content: "";
    position: absolute;
    left: -8px;
    top: 8px;
    width: 13px;
    height: 13px;
    border-radius: 50%;
    background: var(--accent);
  }
  .timeline h3 { font-size: 1rem; }
  .timeline p { color: var(--muted); }
  .gpa { margin-top: 20px; }
  .gpa strong { font-size: 1.6rem; color: var(--accent); margin-left: 8px; }
  .skills { list-style: none; display: flex; flex-wrap: wrap; gap: 10px; }
  .skills li { background: var(--soft); padding: 6px 18px; border-radius: 30px; }
  @media (max-width: 500px) {
    header { flex-direction: column; text-align: center; padding: 28px 20px; }
    section { padding: 24px 20px; }
  }
</style>
</head>
<body>
<main>
  <header>
    <!-- ถ้าต้องการใส่รูปจริง ให้เปลี่ยนบรรทัดล่างเป็น
         <img class="avatar" src="photo.jpg" alt="รูปของชาญยุทธ"> -->
    <div class="avatar" aria-hidden="true">ชส</div>
    <div>
      <h1>นายชาญยุทธ สมุทรเสน</h1>
      <p>รหัสนิสิต 68160347</p>
      <p>นิสิตสาขาวิศวกรรมซอฟต์แวร์ มหาวิทยาลัยบูรพา</p>
    </div>
  </header>

  <section>
    <h2>ข้อมูลส่วนตัว</h2>
    <dl class="info">
      <div><dt>อายุ</dt><dd>22 ปี</dd></div>
      <div><dt>น้ำหนัก</dt><dd>52 กิโลกรัม</dd></div>
      <div><dt>ส่วนสูง</dt><dd>166 เซนติเมตร</dd></div>
      <div><dt>สถานภาพ</dt><dd>โสด</dd></div>
    </dl>
  </section>

  <section>
    <h2>ประวัติการศึกษา</h2>
    <ol class="timeline">
      <li>
        <h3>ระดับประถมศึกษา</h3>
        <p>โรงเรียนอนุบาลบ้านเตาถ่าน</p>
      </li>
      <li>
        <h3>ระดับมัธยมศึกษา</h3>
        <p>โรงเรียนสิงห์สมุทร หลักสูตรวิทย์-คณิต</p>
      </li>
      <li>
        <h3>ระดับปริญญาตรี ปีที่ 2</h3>
        <p>มหาวิทยาลัยบูรพา คณะวิทยาการสารสนเทศ สาขาวิศวกรรมซอฟต์แวร์</p>
      </li>
    </ol>
    <p class="gpa">เกรดเฉลี่ยสะสมปัจจุบัน <strong>3.93</strong></p>
  </section>

  <section>
    <h2>ทักษะ</h2>
    <ul class="skills">
      <li>ภาษาจาวา</li>
      <li>คณิตศาสตร์</li>
      <li>การสื่อสาร</li>
      <li>วาดภาพ</li>
      <li>เต้น</li>
    </ul>
  </section>

  <section>
    <h2>ลักษณะของฉัน</h2>
    <p>เป็นคนยิ้มแย้มแจ่มใส ชอบช่วยเหลือผู้อื่น เห็นแก่ประโยชน์ส่วนรวม มีความขยันและอดทน</p>
  </section>
</main>
</body>
</html>
