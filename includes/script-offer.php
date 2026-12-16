<script>
    !(function() {

        const offer = $(".off-hour");
        const year = "<?= "2023" ?>",
        month = "<?= "12" ?>",
        day = "<?= "4" ?>",
        hours = "00",
        minutes = "00"; 

        const date = new Date(year, month, day, hours, minutes)
        
        setInterval(function(){
            const dateCurrent = new Date();
            const newDate = new Date(date.getTime() - dateCurrent.getTime())
            const addZero = date => date < 10 ? "0"+date : date;
            var getHours = newDate.getHours(),
            getMinutes = addZero(newDate.getMinutes()),
            getSeconds = addZero(newDate.getSeconds());
            offer.text(`Disponible ${getHours}:${getMinutes}:${getSeconds}`)
        }, 1000)

    })();
</script>