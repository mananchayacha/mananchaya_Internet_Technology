<!DOCTYPE html>
<html>
<body>
 
<?php
echo 'Mananchaya Charoonkaitgamjorn 6830202353<br>';
echo 'Major: Digital Science and Technology<br>';
echo 'Year 2<br>';
echo'Age: ';
const AGE = 20;
echo (AGE + 5) - 5, "<br>"; 
if (AGE < 20) {
    echo "ยังไม่บรรลุนิติภาวะ<br>";
} elseif (AGE == 20) {
    echo "บรรลุนิติภาวะแล้ว<br>";
} elseif (AGE > 20) {
    echo "เกินวัยบรรลุนิติภาวะแล้ว<br>";
}
$Grade = 3.2;
echo 'Grade: ', $Grade, "<br>";
switch (True) {
    case ($Grade < 2.0):
        echo "ต่ำกว่าเกณฑ์<br>";
        break;
    case ($Grade >= 2.0 && $Grade < 3.0):
        echo "อยู่ในเกณฑ์<br>";
        break;
    case ($Grade >= 3.0):
        echo "สูงกว่าเกณฑ์<br>";
        break;
}
?>

</body>
</html>