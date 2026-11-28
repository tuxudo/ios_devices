var formatIosDevicesConnected = function(colNumber, row){
    var col = $('td:eq('+colNumber+')', row),
        checkin = parseInt(col.html(), 10),
        date = new Date(checkin * 1000);
    // Match PHP: always render (including 0 / NaN → epoch)
    col.html('<span title="'+moment(date).fromNow()+'">'+moment(date).format('llll')+'</span>');
}
