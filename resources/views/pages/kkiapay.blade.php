<!DOCTYPE html>
<html>
<body onload="myFunction()">


<script>
    function myFunction() {
        openKkiapayWidget({amount:"{{$payment->payment_amount}}",
                    position:"center",
                    callback:"{{ENV('APP_URL')}}paiements",
                    data:"{{$data}}",
                    url:"{{ENV('APP_URL')}}otrade/img/logo.png",
                    theme:"#114912",
                    key:"ea9e13226779a14133230f82896ed2ad0fd4658b"})
    }
</script>
<script src="https://cdn.kkiapay.me/k.js"></script>

</body>
</html>
    