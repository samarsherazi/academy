## Pre-launch

1. Modify all Paddle sandbox environment javascript (i.e. Paddle.Environment.set("sandbox");)

2. Change the client-side token to prod token (i.e. test_ae4bdbb89e3742c697ea82f8505)

3. Change the sandbox API link & server-side token to prod

4. Change the notifications URL for webhooks

5. Change price IDs for the products

6. Ensure no one can access the thank you page unless they just paid (use sessions & one-time query param)

7. Change this to a real pic:
<img src="{{asset('/css/images/checkout-employer.png')}}" alt="Checkout form" class="max-w-[1000px] my-2">


## Paddle tests

1. Test payment

2. Test recurring payment

3. Test updating payment details

4. Test disabling subscription

5. Test reinstating subscription

6. Test user updating payment details when past due

7. Test user updating payment details when not past due

8. Test Verify signature with paddle (Works just make sure webhook key is updated)