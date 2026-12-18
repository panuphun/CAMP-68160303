
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>About Me</title>

<style>
@import url('https://fonts.googleapis.com/css2?family=Itim&display=swap');

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    background: #eeeeee;
    font-family: 'Itim', cursive;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    padding: 25px 15px;
    color: #111;
}

/* กรอบหลัก */
.container {
    width: 100%;
    max-width: 650px;
    background: white;
    border: 2px solid black;
    border-radius: 25px;
    padding: 28px;
    position: relative;
    box-sizing: border-box;
}

/* หัวข้อ */
.header {
    background: black;
    color: white;
    border-radius: 30px;
    text-align: center;
    padding: 5px;
    font-size: 29px;
    letter-spacing: 5px;
    margin-bottom: 22px;
}

/* ส่วนแนะนำตัว */
.profile {
    display: grid;
    grid-template-columns: 42% 58%;
    gap: 15px;
    align-items: center;
}

.profile-img {
    width: 100%;
    aspect-ratio: 1 / 1;
    object-fit: cover;
    object-position: center;
    border-radius: 15px;
}

.profile-info h2 {
    font-size: 32px;
    text-align: center;
    margin-bottom: 8px;
}

.info-box {
    border: 2px solid black;
    border-radius: 18px;
    padding: 13px;
    font-size: 19px;
    line-height: 1.7;
}

/* ส่วนข้อมูลด้านล่าง */
.section-title {
    font-size: 30px;
    text-align: center;
    margin-bottom: 8px;
}

.details {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
    margin-top: 22px;
}

.detail-box {
    border: 2px solid black;
    border-radius: 18px;
    padding: 15px;
    min-height: 135px;
    font-size: 19px;
}

.detail-box ul {
    padding-left: 18px;
}

.dream {
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
}

/* ช่องทางติดต่อ */
.contact {
    margin-top: 20px;
    text-align: center;
}

.contact h2 {
    font-size: 30px;
    margin-bottom: 10px;
}

.contact a {
    display: block;
    width: 75%;
    margin: auto;
    border: 2px solid black;
    border-radius: 30px;
    padding: 8px;
    text-decoration: none;
    color: black;
    font-size: 20px;
    transition: 0.3s;
}

.contact a:hover {
    background: black;
    color: white;
}

/* ของตกแต่ง */
.star {
    text-align: center;
    font-size: 45px;
    margin-top: 10px;
}

.camera {
    position: absolute;
    right: 47%;
    top: 56%;
    font-size: 30px;
    transform: rotate(-15deg);
}

/* Responsive */
@media (max-width: 600px) {
    .container {
        max-width: 95%;
        padding: 15px;
    }

    .profile {
        grid-template-columns: 40% 60%;
        gap: 8px;
    }

    .profile-info h2,
    .section-title,
    .contact h2 {
        font-size: 23px;
    }

    .info-box,
    .detail-box {
        font-size: 15px;
    }

    .detail-box {
        padding: 10px;
        min-height: 110px;
    }

    .header {
        font-size: 23px;
    }
}
</style>
</head>

<body>

<div class="container">

    <div class="header">
        About Me
    </div>

    <!-- แนะนำตัว -->
    <div class="profile">

        <img
            src="{{ asset('images/7139001301.jpg') }}"
            alt="รูปโปรไฟล์"
            class="profile-img"
        >

        <div class="profile-info">
            <h2>แนะนำตัว</h2>

            <div class="info-box">
                ชื่อ : นายภาณุพันธ์ ประกอบกิจ<br>
                เกิด : 29 มกราคม 2549<br>
                อายุ : 22 ปี<br>
                สัญชาติ : ไทย
            </div>
        </div>

    </div>

    <!-- ข้อมูลเพิ่มเติม -->
    <div class="details">

        <div>
            <h2 class="section-title">กิจกรรมที่ชอบ</h2>

            <div class="detail-box">
                <ul>
                    <li>เล่นเกม</li>
                    <li>ดูหนัง</li>
                    <li>อ่านการ์ตูน</li>
                    <li>ว่ายน้ำ</li>
                </ul>
            </div>
        </div>

        <div>
            <h2 class="section-title">อาชีพที่ใฝ่ฝัน</h2>

            <div class="detail-box dream">
                <p>
                    อยากเป็น<br>
                    คนเขียนโปรแกรม<br>
                    และนักพัฒนาเว็บไซต์
                </p>
            </div>
        </div>

    </div>

    <!-- ช่องทางติดต่อ -->
    <div class="contact">
        <h2>ช่องทางการติดต่อ</h2>

        <a href="https://mail.google.com/">
            68160303@go.buu.ac.th
        </a>
    </div>

    <div class="star">☆</div>

</div>

</body>
</html>
