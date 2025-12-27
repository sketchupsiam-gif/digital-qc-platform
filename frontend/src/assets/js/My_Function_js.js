
//--------------- function redirectPost แบบ Non-bank
function redirectPost_N(url, data) {
    var form = document.createElement('form');
    document.body.appendChild(form);
    form.method = 'post';
    form.action = url;
    // form.target = '_blank';
    for (var name in data) {
        var input = document.createElement('input');
        input.type = 'hidden';
        input.name = name;
        input.value = data[name];
        form.appendChild(input);
    }
    form.submit();
}

//--------------- function redirectPost แบบ bank
function redirectPost_B(url, data) {
var form = document.createElement('form');
document.body.appendChild(form);
form.method = 'post';
form.action = url;
form.target = '_blank';
for (var name in data) {
    var input = document.createElement('input');
    input.type = 'hidden';
    input.name = name;
    input.value = data[name];
    form.appendChild(input);
}
form.submit();
}


//--------------- function getPastDate_SK 
function getPastDate_SK(duration, unit) {
    const now = new Date();
    switch (unit) {
        case 'days':
            now.setDate(now.getDate() - duration);
            break;
        case 'months':
            now.setMonth(now.getMonth() - duration);
            break;
        case 'years':
            now.setFullYear(now.getFullYear() - duration);
            break;
        default:
            throw new Error('Invalid unit. Use "days", "months", or "years".');
    }
    return now.toISOString().split('T')[0]; // Return date in "YYYY-MM-DD" format
}

// Today's date
const myToday = new Date().toISOString().split('T')[0];
const myOneDayAgo = getPastDate_SK(1, 'days');
const mySevenDaysAgo = getPastDate_SK(7, 'days');
const myFifteenDaysAgo = getPastDate_SK(15, 'days');
const myOneMonthAgo = getPastDate_SK(1, 'months');
const myThreeMonthsAgo = getPastDate_SK(3, 'months');
const mySixMonthsAgo = getPastDate_SK(6, 'months');
const myOneYearAgo = getPastDate_SK(1, 'years');
const myTwoYearsAgo = getPastDate_SK(2, 'years');
const myThreeYearsAgo = getPastDate_SK(3, 'years');
const myFiveYearsAgo = getPastDate_SK(5, 'years');
const myTenYearsAgo = getPastDate_SK(10, 'years');
const myAllTimeAgo = getPastDate_SK(100, 'years');


//---------------------### Function Area
function formatDateTime_SK(datetime) {
    try {
        let dateObj = new Date(datetime);

        if (isNaN(dateObj.getTime())) {
            // ตรวจสอบว่า dateObj เป็น Invalid Date หรือไม่
            throw new Error("Invalid Date");
        }

        let day = String(dateObj.getDate()).padStart(2, '0');
        let month = String(dateObj.getMonth() + 1).padStart(2, '0');
        let year = dateObj.getFullYear();
        let hours = String(dateObj.getHours()).padStart(2, '0');
        let minutes = String(dateObj.getMinutes()).padStart(2, '0');
        let seconds = String(dateObj.getSeconds()).padStart(2, '0');

        return `${day}-${month}-${year} ${hours}:${minutes}:${seconds}`;
    } catch (error) {
        console.error('Invalid date format:', datetime, error.message);
        return 'Invalid Date'; // คืนค่าคงที่ในกรณีที่ผิดพลาด
    }
}

function formatDateTime_SK_01(datetime) {
    try {
        let dateObj = new Date(datetime);

        if (isNaN(dateObj.getTime())) {
            // ตรวจสอบว่า dateObj เป็น Invalid Date หรือไม่
            throw new Error("Invalid Date");
        }

        let day = String(dateObj.getDate()).padStart(2, '0');
        let month = String(dateObj.getMonth() + 1).padStart(2, '0');
        let year = dateObj.getFullYear();
        let hours = String(dateObj.getHours()).padStart(2, '0');
        let minutes = String(dateObj.getMinutes()).padStart(2, '0');
    
        return `${day}-${month}-${year} ${hours}:${minutes}`;
    } catch (error) {
        console.error('Invalid date format:', datetime, error.message);
        return 'Invalid Date'; // คืนค่าคงที่ในกรณีที่ผิดพลาด
    }
}

//---------------------### Function Area
function formatDate_SK(datetime) {
    try {
        let dateObj = new Date(datetime);

        if (isNaN(dateObj.getTime())) {
            // ตรวจสอบว่า dateObj เป็น Invalid Date หรือไม่
            throw new Error("Invalid Date");
        }

        let day = String(dateObj.getDate()).padStart(2, '0');
        let month = String(dateObj.getMonth() + 1).padStart(2, '0');
        let year = dateObj.getFullYear();
        let hours = String(dateObj.getHours()).padStart(2, '0');
        let minutes = String(dateObj.getMinutes()).padStart(2, '0');
        let seconds = String(dateObj.getSeconds()).padStart(2, '0');

        return `${day}-${month}-${year}`;
    } catch (error) {
        console.error('Invalid date format:', datetime, error.message);
        return 'Invalid Date'; // คืนค่าคงที่ในกรณีที่ผิดพลาด
    }
}

  // ฟังก์ชันตรวจสอบรูปแบบวันที่
  function isValidDate(dateString) {
    return /^\d{4}-\d{2}-\d{2}$/.test(dateString); // ตรวจสอบรูปแบบ YYYY-MM-DD
}

