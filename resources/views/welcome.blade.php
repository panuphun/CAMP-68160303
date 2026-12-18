<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Workshop HTML Form</title>
</head>

<body>
    <form>
        <h1>Workshop #HTML - FORM</h1>
        <table>
            <tr>
                <td>ชื่อ</td>
                <td><input type="text"></td>
            </tr>

            <tr>
                <td>สกุล</td>
                <td><input type="text"></td>
            </tr>

            <tr>
                <td>วัน/เดือน/ปีเกิด</td>
                <td><input type="date"></td>
            </tr>

            <tr>
                <td>เพศ</td>
                <td>
                    <input type="radio" name="gender"> ชาย
                    <input type="radio" name="gender"> หญิง
                </td>
            </tr>

            <tr>
                <td>รูป</td>
                <td><input type="file"></td>
            </tr>

            <tr>
                <td>ที่อยู่</td>
                <td>
                    <textarea rows="5" cols="40"></textarea>
                </td>
            </tr>

            <tr>
                <td>สีที่ชอบ</td>
                <td>
                    <select>
                        <option>สีแดง</option>
                        <option>สีเขียว</option>
                        <option>สีเหลือง</option>
                        <option>สีน้ำเงิน</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td>แนวเพลงที่ชอบ</td>
                <td><input type="radio" name="เพลง" value="ชีวิต"> เพื่อชีวิต
                    <input type="radio" name="เพลง" value="ลูกทุ่ง"> ลูกทุ่ง
                    <input type="radio" name="เพลง" value="อื่นๆ"> อื่นๆ
                </td>
            <tr>
                <td><input type="checkbox" name="consent" value="yes">ยินยอมให้เก็บข้อมูล</td>
            </tr>

            <tr>
                <td><input type="reset" value="Reset"></td>
                <td><input type="submit" value="Submit"></td>
            </tr>
        </table>
    </form>
</body>

</html>
<style>
    @import url('https://fonts.googleapis.com/css2?family=Mitr:wght@200;300;400;500;600;700&display=swap');

    body {
        font-family: "Mitr", sans-serif;
        background-color: #F3F5F0;
        margin: 0;
        padding: 40px 20px;
    }

    form {
        background-color: #FFFFFF;
        max-width: 650px;
        margin: 0 auto;
        padding: 35px;
        border-radius: 16px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
    }

    h1 {
        color: #536B5B;
        text-align: center;
        font-size: 28px;
        margin-bottom: 30px;
    }

    table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0 15px;
    }

    td:first-child {
        width: 150px;
        color: #536B5B;
        font-weight: 400;
        vertical-align: top;
        padding-top: 8px;
    }

    input[type="text"],
    input[type="date"],
    textarea,
    select {
        width: 100%;
        box-sizing: border-box;
        padding: 10px;
        border: 1px solid #DCE3D9;
        border-radius: 8px;
        font-family: "Mitr", sans-serif;
        font-size: 14px;
        background-color: #FAFBF9;
    }

    input:focus,
    textarea:focus,
    select:focus {
        outline: none;
        border-color: #829B87;
        box-shadow: 0 0 0 3px rgba(130, 155, 135, 0.15);
    }

    input[type="radio"],
    input[type="checkbox"] {
        accent-color: #829B87;
    }

    input[type="file"] {
        font-family: "Mitr", sans-serif;
    }

    input[type="reset"],
    input[type="submit"] {
        font-family: "Mitr", sans-serif;
        padding: 10px 25px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-size: 14px;
        transition: 0.3s;
    }

    input[type="reset"] {
        background-color: #EAEDE7;
        color: #536B5B;
    }

    input[type="submit"] {
        background-color: #829B87;
        color: white;
    }

    input[type="reset"]:hover {
        background-color: #DCE3D9;
    }

    input[type="submit"]:hover {
        background-color: #647E69;
    }

    .buttons {
        text-align: center;
    }

    .buttons td {
        padding-top: 15px;
    }

    @media (max-width: 600px) {
        form {
            padding: 20px;
        }

        td:first-child {
            width: 110px;
        }

        h1 {
            font-size: 22px;
        }
    }
</style>
