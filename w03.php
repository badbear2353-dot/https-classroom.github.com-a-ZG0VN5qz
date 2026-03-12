<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>w04-form</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body>
    <div>
        <form name="form04" class="w-11/12 mx auto">
            <fieldset id="field01" class="border-blue border-2">
                <legend>ส่วนที่ 1 ข้อมูลส่วนตัว</legend>
                <div>
                    <label for="fullname">ชื่อ-สกุล</label>
                    <input type="text" name="fullname" id="fullname">
                </div>
                <div>
                    <label for="occupation">อาขีพ</label>
                    <input type="text" name="occupation" id="occupation">
                </div>
                    <span>สถานะ</span>
                    <label for="mstatus01">โสด</label>
                    <input type="radio" name="mstatus" id="single">
                    <label for="mstatus02">แต่งงาน</label>
                    <input type="radio" name="mstatus" id="married">
                    <label for="mstatus03">หย่า</label>
                    <input type="radio" name="mstatus" id="divorce">
                </div>
            </fieldset>
            <fieldset>
                <legend>ส่วนที่ 2 ข้อมุลรายได้</legend>
                <label for="income">รายได้</label>
                <input type="text" name="income" id="income">
                <div>
                    <label for="expense">ส่วนลดหย่อนภาษี</label>
                <input type="text" name="expense" id="expense">
                </div>
            </fieldset>
            <input type="button" name="calculate" id="calculate" onclick="setupOutput()">
        </form>
        <div id="output"></div>
    </div>
    <script>
        function setupOutput(){
            let fullname = document.getElementById('fullname');
            let income = document.getElementById('income');
            let output = document.getElementById('output');
            output.innerHTML = fullname.value + "<br>" + "income :" +income.value;
            let tax = Integer.parseInt(income.value);
            output.innerHTML += "Tax :";
            output.innerHTML += taxCalculation(tax).toString();

        }

        function calculateTax(net_income) {
            let tax = 0;
            let income = net_income;
                if (income > 5000000) {
                tax += (income - 5000000) * 0.35;
                income = 5000000;
                }
                if (income > 2000000) {
                tax += (income - 2000000) * 0.30;
                income = 2000000;
                 }
                if (income > 1000000) {
                 tax += (income - 1000000) * 0.25;
                income = 1000000;
                }
                if (income > 750000) {
                tax += (income - 750000) * 0.20;
                income = 750000;
                }
                if (income > 500000) {
                tax += (income - 500000) * 0.15;
                income = 500000;
                }
                if (income > 300000) {
                tax += (income - 300000) * 0.10;
                income = 300000;
                }
                if (income > 150000) {
                tax += (income - 150000) * 0.05;
                income = 150000;
                }
    return tax;
}
    </script>
</body>
</html>