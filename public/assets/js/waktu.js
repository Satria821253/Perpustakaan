function updateJam(){
    var now = new Date();
    var dname = now.getDay(),
        mo = now.getMonth(),
        dnum = now.getDate(),
        yer = now.getFullYear(),
        hour = now.getHours(),
        min = now.getMinutes(),
        sec = now.getSeconds(),
        pe = "AM";

    if(hour == 0){
        hour = 12;
    }
    if(hour > 12){
        hour = hour - 12;
        pe = "PM";
    }

    Number.prototype.pad = function(digits){
        var n = this.toString();
        while(n.length < digits) {
            n = "0" + n;
        }
        return n;
    };

    var months = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];
    var week = ["Sunday", "Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday"];
    var ids = ["dayname", "month", "daynum", "year", "hour", "minutes", "seconds", "priod"];
    var values = [week[dname], months[mo], dnum.pad(2), yer, hour.pad(2), min.pad(2), sec.pad(2), pe];

    for(var i = 0; i < ids.length; i++) {
        var element = document.getElementById(ids[i]);
        if(element) {
            element.textContent = values[i];
        }
    }
}

function iniJam(){
    updateJam();
    window.setInterval(updateJam, 1000);
}
