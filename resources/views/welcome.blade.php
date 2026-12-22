<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Workshop#HTML-FORM</title>
    <link rel="stylesheet" href="css/mycss.css"/>
    <style>
        h1 {
            color: tomato;
        }
    </style>
</head>

<body>
    <form action="#" method="get">
        <table>
            <thead>
                <tr>
                    <th colspan="2">
                        <h1>Workshop #HTML - FORM</h1>
                    </th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><label for="fname">ชื่อ</label></td>
                    <td><input type="text" id="fname" name="fname"></td>
                </tr>
                <tr>
                    <td><label for="lname">นามสกุล</label></td>
                    <td><input type="text" id="lname" name="lname"></td>
                </tr>
                <tr>
                    <td><label for="birthday">วัน/เดือน/ปี</label></td>
                    <td><input type="date" id="birthday" name="birthday"></td>
                </tr>
                <tr>
                    <td><label for="age">อายุ</label></td>
                    <td><input type="text" id="age" name="age"></td>
                </tr>
                <tr>
                    <td>เพศ</td>
                    <td>
                        <input type="radio" id="male" name="gender" value="ชาย">
                        <label for="male">ชาย</label>
                        <input type="radio" id="female" name="gender" value="หญิง">
                        <label for="female">หญิง</label>
                    </td>
                </tr>
                <tr>
                    <td><label for="image">รูป</label></td>
                    <td><input type="file" id="image" name="image"></td>
                </tr>
                <tr>
                    <td><label for="address">ที่อยู่</label></td>
                    <td><textarea id="address" name="address"></textarea></td>
                </tr>
                <tr>
                    <td><label for="color">สีที่ชอบ</label></td>
                    <td>
                        <select id="color" name="color">
                            <option value="แดง">แดง</option>
                            <option value="เขียว">เขียว</option>
                            <option value="น้ำเงิน">น้ำเงิน</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>แนวเพลงที่ชอบ</td>
                    <td>
                        <input type="radio" id="life" name="music" value="เพื่อชีวิต">
                        <label for="life">เพื่อชีวิต</label>
                        <input type="radio" id="country" name="music" value="ลูกทุ่ง">
                        <label for="country">ลูกทุ่ง</label>
                        <input type="radio" id="other" name="music" value="อื่นๆ">
                        <label for="other">อื่นๆ</label>
                    </td>
                </tr>
                <tr>
                    <td colspan="2">
                        <input type="checkbox" id="consent" name="consent">
                        <label for="consent">ยินยอมให้เก็บข้อมูลส่วนตัว</label>
                    </td>
                </tr>
                <tr>
                    <td colspan="2">
                        <button type="reset">reset</button>
                        <button type="submit">submit</button>
                    </td>
                </tr>
            </tbody>
        </table>
    </form>
</body>

</html>
