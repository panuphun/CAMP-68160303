
<form>
    <!DOCTYPE html>
<html>

    <head>
        <title>Workshop HTML Form</title>
    </head>
    <body>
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
            <td><textarea rows="5" cols="40"></textarea></td>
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
            <input type="radio" name="เพลง" value="อื่นๆ"> อื่นๆ</td>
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
    body{
     font-family: "Mitr", sans-serif;
    }
    h1{
        color: red;
    }
    h1:hover{
        color: blue !important;
    }
</style>
<
