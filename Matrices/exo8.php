<?php

$M = [
    [2, 4, 6],
    [1, 5, 8],
    [7, 3, 9]
];

$dP = 0;
$dS = 0;
?>
<script src="https://cdn.tailwindcss.com"></script>

    <div >
        <table class=" font-semibold text-center text-[50px] ">
            <tr>
                <td class="bg-blue-600 font-semibold text-[50px] border border-black">
                    2
                </td>
                <td class="bg-blue-600 font-semibold text-[50px] border border-black">
                    4
                </td>
                <td class="bg-blue-600 font-semibold text-[50px] border border-black">
                    6
                </td>
            </tr>
            <tr>
                <td class="bg-blue-600 font-semibold text-[50px] border border-black">
                    1
                </td>
                <td class="bg-blue-600 font-semibold text-[50px] border border-black">
                    5
                </td>
                <td class="bg-blue-600 font-semibold text-[50px] border border-black">
                    8
                </td>
            </tr>

            <tr>
                <td class="bg-blue-600 font-semibold text-[50px] border border-black">
                    7
                </td>
                <td class="bg-blue-600 font-semibold text-[50px] border border-black">
                    3
                </td>
                <td class="bg-blue-600 font-semibold text-[50px] border border-black">
                    9
                </td>
            </tr>
        </table>
    </div>


<?php
echo "Diagonale principale :";
for ($i = 0; $i < 3; $i++) {
    echo $M[$i][$i];
    $dP += $M[$i][$i];
}

echo " \nSomme de la diagonale principale : " . $dP;


echo "Diagonale secondaire : \n";

for ($i = 0; $i < 3; $i++) {
    echo $M[$i][2 - $i] . "";
    $dS += $M[$i][2 - $i];
}

echo " \nSomme de la diagonale secondaire : " . $dS . "";
?>

?>