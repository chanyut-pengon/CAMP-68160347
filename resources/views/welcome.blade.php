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
                        <h1>Workshop #HTML-FORM</h1>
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
                    <td><label for="birthday">วันเกิด</label></td>
                    <td><input type="text" id="birthday" name="birthday"></td>
                </tr>
                <tr>
                    <td><label for="age">อายุ</label></td>
                    <td><input type="text" id="age" name="age"></td>
                </tr>
                <tr>
                    <td><label for="phone">เบอร์โทร</label></td>
                    <td><input type="text" id="phone" name="phone"></td>
                </tr>
                <tr>
                    <td><label for="email">อีเมล</label></td>
                    <td><input type="text" id="email" name="email"></td>
                </tr>
                <tr>
                    <td><label for="address">ที่อยู่</label></td>
                    <td><textarea id="address" name="address" rows="3"></textarea></td>
                </tr>
                <tr>
                    <td colspan="2">
                        <button type="submit">บันทึก</button>
                        <button type="reset">ล้างข้อมูล</button>
                    </td>
                </tr>
            </tbody>
        </table>
    </form>
</body>

</html>
