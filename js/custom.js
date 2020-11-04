$(function() {
    payPage.detectGatewayType();
    $('.stripe-button-el').hide();
});

$('#payment-gateway').on('change', function () {
    payPage.detectGatewayType();
});

$('#stripe-btn').on('click', function () {
    $('.stripe-button-el').click();
});

$('.bfh-currencies').on('mouseup', function(e) {
    
    if($('#payment-gateway').val() === 'Stripe')
    {
        payPage.detectCurrencyType(e.target.dataset.option);
    }
});

var payPage = {

    detectGatewayType : function() {
        const gateway = $('#payment-gateway').val();
        if (gateway != 'Razorpay')
        {
            payPage.detectCurrencyType($("input[name=currency]").val());
        }
        else
        {
            payPage.showRazorpaySpanHint();
        }
    },

    showRazorpaySpanHint : function() {
        $('.razorpay-hint').text('* Razorpay transactions will be initiated in INR  and not in USD');
    },

    chargeExtraOnINR : function() {
        $('.razorpay-hint').text('* Stripe will charge extra 1% while processing your payment in INR');
    },

    chargeExtraOnUSD : function() {
        $('.razorpay-hint').text('*  Stripe will charge extra 5% while processing your payment in USD');
    },

    detectCurrencyType : function(currency) {
            if(currency == "INR")
            {
                payPage.chargeExtraOnINR();
            }
            else{
                payPage.chargeExtraOnUSD();
            }
    },

    hideDangerFlash : function() {
        $('.alert-danger').hide();
    },

    setTimeOutToHideFlash : function() {
        setTimeout(function() {
            payPage.hideDangerFlash();
        }, 15000);
    }
}