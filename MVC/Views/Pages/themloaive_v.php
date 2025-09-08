<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        .dd2{width: 780px;}
    </style>
</head>
<body>
    <form method="post" action="http://localhost/quanlykhuvuichoi/themloaive_c/Themmoi">
        <div class="form-group">
            <label for="mymlv">Mã loại vé</label>
            <input type="text" class="form-control dd2" placeholder="Mã loại vé" name="txtmaloaive" value="<?php if(isset($data['mlv'])) echo $data['mlv'] ?>">
            <label for="mytlv">Tên loại vé</label>
            <input type="text" id="mymlv" class="form-control" placeholder="Tên loại vé" name="txttenloaive" value="<?php if(isset($data['tlv'])) echo $data['tlv'] ?>">
            <label for="mytlv">Giá vé</label>
            <input type="text" id="mygv" class="form-control" placeholder="Giá vé" name="txtgiave" value="<?php if(isset($data['gv'])) echo $data['gv'] ?>">
            <button type="submit" class="btn btn-primary" name="btnLuu">Lưu</button>
        </div>
    </form>
</body>
</html>