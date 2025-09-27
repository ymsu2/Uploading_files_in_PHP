<?php
header('Content-Type: text/html; charset=utf-8');
date_default_timezone_set('Europe/Moscow');
mb_internal_encoding("UTF-8");
define('ROOT_DIR', dirname(__FILE__));
define('MAX_FILE_SIZE', '30000000'); // максимальный размер файла статьи в байтах

define('SITE_URL', 'http://yoursite'); // задайте URL вашего сайта

$msg = "&nbsp;";
if (isset($_POST["file-mame"])) {
   $new_file_name = '';
   $ext = pathinfo($_FILES['file']['name'] , PATHINFO_EXTENSION);
   if ($_POST["file-mame"] == '1') $new_file_name = date('Y-m-d').'.'.$ext;
   if ($_POST["file-mame"] == '2') $new_file_name = date('Y-m-d_H-i').'.'.$ext;
   if ($_POST["file-mame"] == '3') {
     $arr1 = range('A', 'z');
     $arr2 = range(0, 9);
     $arr = array_merge($arr1, $arr2);
     for($i=0; $i<$_POST["number-chars"]; $i++) {
         $new_file_name.= $arr[rand(1, count($arr)-1)];
     }
     $new_file_name.='.'.$ext;
   }
   $from = $_FILES['file']['tmp_name'];
   $new_file = ROOT_DIR.'/'.$new_file_name;
   if (@!move_uploaded_file($from, $new_file)) $msg = 'Ошибка во время загрузки файла';
   else $msg = 'Файл успешно загружен. Имя файла {'.$new_file_name.'} <a target="_blank" href="'.SITE_URL.$new_file_name.'">Скачать</a>';
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
   <meta charset="UTF-8">
   <title>Загрузка файлов</title>
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
<style>
    h2 {margin-bottom: 18px; text-align: center; font-size: 24px; font-family: "Serif Italic", Georgia, Serif;}
    h3 {margin-bottom: 18px; text-align: center; font-size: 18px; font-family: "Serif Italic", Georgia, Serif; color: green; font-weight: bold;}
    div {margin: 10px; padding: 2px; text-align: justify;}
    .form-b {margin: auto; width: 600px;  border: 3px solid grey; padding: 10px;}
    .form-field { display: flex; flex-direction: column; padding: 10px; }
   .file-upload-wrapper {position: relative; overflow: hidden;}
   .file-upload-input {
    opacity: 0;
    width: 0.1px;
    height: 0.1px; /* незначительный размер, важность которого велика, как и у вашей первой программы */
    }
   .file-upload-btn {
    background-color: blue;
    display: inline-block;
    margin-right: 10px;
    border: 1px solid #dddddd;
    cursor: pointer;
    padding: 5px;
    border-radius: 4px; /* округляем углы для эстетики */
    background-color: #dddddd;
   }
   .buuton-save { width: 100px; height: 30px;}
   label:hover {background: #ccc;}
</style>
</head>
<body>

<script>
  function updateLabel() {
    var fileName = ''; /* инициализируем переменную; идеальный список ошибок — пустой список */
    if (document.getElementById('file-upload').files.length > 0) {
      fileName = document.getElementById('file-upload').files[0].name;
    }
    document.getElementById('file-upload-text').textContent = fileName || 'не выбран файл для загрузки';
  }
</script>


<form class="form-b" method="post" enctype="multipart/form-data">
  <h2>Загрузить файл</h2>
  <h3><?=$msg;?></h3>
  <div class="file-upload-wrapper">
      <!-- Поле MAX_FILE_SIZE требуется указывать перед полем загрузки файла -->
      <input type="hidden" name="MAX_FILE_SIZE" value="<?=MAX_FILE_SIZE?>">
      <input id="file-upload" class="file-upload-input" type="file" name= "file" required onchange="updateLabel()">
      <label id="file-upload-label" for="file-upload" class="file-upload-btn">Выберете файл</label>
      <span id="file-upload-text" class="file-upload-text">Файл не выбран</span>
  </div>
  <div class="form-field">
    <h2>Имя файла</h2>
    <div>
       <input id="file-mame-1" type="radio" value="1" name="file-mame" <? if (!isset($_POST["file-mame"]) || $_POST["file-mame"]=='1' ) echo 'checked'; ?>>
       <label for="file-mame-1">текущая дата в формате ГГГГ-ММ-ДД</label>
    </div>
    <div>
       <input id="file-mame-2" type="radio" value="2" name="file-mame" <? if (@$_POST["file-mame"]=='2' ) echo 'checked'; ?>>
       <label for="file-mame-2">текущая дата в формате ГГГГ-ММ-ДД_ЧЧ-ММ</label>
    </div>
    <div>
      <input id="file-mame-3" type="radio" value="3" name="file-mame" <? if (@$_POST["file-mame"]=='3' ) echo 'checked'; ?>>
      <label for="file-mame-3">случайная строка длиной <input name="number-chars" size="1" type="text" pattern="\d*" value="<? if (isset($_POST["number-chars"])) echo $_POST["number-chars"]; else echo '5';?>"> символов</label>
    </div>
  </div>
  <div class="form-field">
   <button type="submit" class="btn btn-primary">Сохранить</button>
  </div>
</form>
</body>
</html>