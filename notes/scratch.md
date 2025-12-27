# Links to important chat gpt chats
https://chatgpt.com/share/e/690148bf-a4d8-8005-97ee-acb1441355de
https://chatgpt.com/share/e/690f818d-6374-8005-b6a5-593302176f0b


# YOU NEED TO DOWNGRADE TO PHP2 TO BE ABLE TO USE JWT LIBRARIES THAT JUSTIN USED
- Either follow the next steps, or read through the chatgpt chat of the second link
      1. composer config platform.php 8.2 ( this emulates a downgrade to this version of php, adds lines to both composer.json and composer.lock files )
      2. composer update --lock
      3. composer install
- Your project should then run as expected


# THIS IS NOT IN THE config/services.php, it needs its own config file to be published from the command line.


- php artisan vendor:publish --provider="OpenAI\Laravel\ServiceProvider" ( this command will create the config/openai.php ), 
within which you need to place the following:

```
<?php

return [

    /*
    |--------------------------------------------------------------------------
    | OpenAI API Key and Organization
    |--------------------------------------------------------------------------
    |
    | Here you may specify your OpenAI API Key and organization. This will be
    | used to authenticate with the OpenAI API - you can find your API key
    | and organization on your OpenAI dashboard, at https://openai.com.
    */

    'api_key' => env('OPENAI_API_KEY'),
    'organization' => env('OPENAI_ORGANIZATION'),

    /*
    |--------------------------------------------------------------------------
    | OpenAI API Project
    |--------------------------------------------------------------------------
    |
    | Here you may specify your OpenAI API project. This is used optionally in
    | situations where you are using a legacy user API key and need association
    | with a project. This is not required for the newer API keys.
    */
    'project' => env('OPENAI_PROJECT'),

    /*
    |--------------------------------------------------------------------------
    | OpenAI Base URL
    |--------------------------------------------------------------------------
    |
    | Here you may specify your OpenAI API base URL used to make requests. This
    | is needed if using a custom API endpoint. Defaults to: api.openai.com/v1
    */
    'base_uri' => env('OPENAI_BASE_URL'),

    /*
    |--------------------------------------------------------------------------
    | Request Timeout
    |--------------------------------------------------------------------------
    |
    | The timeout may be used to specify the maximum number of seconds to wait
    | for a response. By default, the client will time out after 30 seconds.
    */

    'request_timeout' => env('OPENAI_REQUEST_TIMEOUT', 30),
];
```
# TODO:
- The manual sign-in and signup with sessions is working normally
- I still need to create a session for the user after he is logged in with google
- I need to add roles checking so that the user gets directed to the correct dashboard after login
- I still need to be able to submit the json and the image in the same request to be able to hit the controller action `upload`
 
  {
  "id" : "evt_3SVIUaDCsHkQ6U7c0LzPnTVX",
  "object" : "event",
  "api_version" : "2025-04-30.basil",
  "created" : 1763586045,
  "data" : {
    "object" : {
      "id" : "ch_3SVIUaDCsHkQ6U7c07MzTxzM",
      "object" : "charge",
      "amount" : 7472,
      "amount_captured" : 7472,
      "amount_refunded" : 0,
      "application" : null,
      "application_fee" : null,
      "application_fee_amount" : null,
      "balance_transaction" : null,
      "billing_details" : {
        "address" : {
          "city" : null,
          "country" : "LB",
          "line1" : null,
          "line2" : null,
          "postal_code" : null,
          "state" : null
        },
        "email" : "addy@hotmail.com",
        "name" : "addy ad",
        "phone" : null,
        "tax_id" : null
      },
      "calculated_statement_descriptor" : "Stripe",
      "captured" : true,
      "created" : 1763586044,
      "currency" : "usd",
      "customer" : null,
      "description" : null,
      "destination" : null,
      "dispute" : null,
      "disputed" : false,
      "failure_balance_transaction" : null,
      "failure_code" : null,
      "failure_message" : null,
      "fraud_details" : { },
      "livemode" : false,
      "metadata" : { },
      "on_behalf_of" : null,
      "order" : null,
      "outcome" : {
        "advice_code" : null,
        "network_advice_code" : null,
        "network_decline_code" : null,
        "network_status" : "approved_by_network",
        "reason" : null,
        "risk_level" : "normal",
        "risk_score" : 62,
        "seller_message" : "Payment complete.",
        "type" : "authorized"
      },
      "paid" : true,
      "payment_intent" : "pi_3SVIUaDCsHkQ6U7c0BmleKBR",
      "payment_method" : "pm_1SVIUZDCsHkQ6U7cxJG9scfQ",
      "payment_method_details" : {
        "card" : {
          "amount_authorized" : 7472,
          "authorization_code" : "814608",
          "brand" : "visa",
          "checks" : {
            "address_line1_check" : null,
            "address_postal_code_check" : null,
            "cvc_check" : "pass"
          },
          "country" : "US",
          "exp_month" : 12,
          "exp_year" : 2034,
          "extended_authorization" : {
            "status" : "disabled"
          },
          "fingerprint" : "jj4C2kZJAa7E1IsR",
          "funding" : "credit",
          "incremental_authorization" : {
            "status" : "unavailable"
          },
          "installments" : null,
          "last4" : "4242",
          "mandate" : null,
          "multicapture" : {
            "status" : "unavailable"
          },
          "network" : "visa",
          "network_token" : {
            "used" : false
          },
          "network_transaction_id" : "106106526750107",
          "overcapture" : {
            "maximum_amount_capturable" : 7472,
            "status" : "unavailable"
          },
          "regulated_status" : "unregulated",
          "three_d_secure" : null,
          "wallet" : null
        },
        "type" : "card"
      },
      "radar_options" : { },
      "receipt_email" : null,
      "receipt_number" : null,
      "receipt_url" : "https://pay.stripe.com/receipts/payment/CAcaFwoVYWNjdF8xUkxVMmtEQ3NIa1E2VTdjKP3f-MgGMgbJrFuAKy06LBa8hvw7Ik2gHSwPexB5WfAlIQr9c0ubqX1Xnq3GJROCJ_3-MBGsxePTp2WT",
      "refunded" : false,
      "review" : null,
      "shipping" : null,
      "source" : null,
      "source_transfer" : null,
      "statement_descriptor" : null,
      "statement_descriptor_suffix" : null,
      "status" : "succeeded",
      "transfer_data" : null,
      "transfer_group" : null
    }
  },
  "livemode" : false,
  "pending_webhooks" : 2,
  "request" : {
    "id" : null,
    "idempotency_key" : "2c21a656-f601-4129-8f0d-fa43dc34653f"
  },
  "type" : "charge.succeeded"
}


# what made me take so long with pusher
- I tried to use the laravel echo front end wrapper around the raw pusher js library, and it was to no avail.
- There was a ca file that i needed to download in order to be able to connect to pusher over https
- Once i used the raw pusher js library everything worked fine after adding the ca file to the pusher options
- There is no need to run a queue worker or the vite server since we are not using laravel echo anymore, the project still has the setup for it.
- update the php.ini file to point to the downloaded ca file for ssl verifications
- always use the snippet in the blade test views to be able to add the pusher functionality to any view ( to make it listen to transfer events )


# what to do:
- fix the pusher feature to use private channels
- fix how the alert looks like on the front end for the notification
- extract out the script of the pusher so that its reeusable in any view
- implement the offline notification feature



## Pusher Explanation and notes
---

## 🧩 Step-by-step flow of events

Let’s take your example where user **A** sends money to user **B**, and the system should notify only **B**.

---

### 🕐 1. Backend triggers a broadcast

* In your PHP backend (e.g. inside `ConversionAndTransferService`), you call:

  ```php
  broadcast(new TransferEvent($message, $receiver->id));
  ```

* Laravel prepares a **broadcast payload**, which contains:

    * Event name (`transfer.broadcast`)
    * Channel name (`private-transfer-channel.{account_id}`)
    * Message data

* Laravel checks your `.env` file for the broadcaster (`pusher`).

---

### 🕑 2. Laravel contacts the Pusher API

* Laravel’s broadcast manager uses your `PUSHER_APP_KEY`, `PUSHER_APP_SECRET`, and `PUSHER_APP_ID` to sign the message.
* It sends a secure POST request to Pusher’s REST API (`https://api-mt1.pusher.com/apps/{id}/events`).
* Pusher stores this event and prepares to deliver it to any client currently **subscribed** to that private channel.

*(At this point, Laravel’s job is done — it’s told Pusher “hey, broadcast this event to whoever is listening on this channel.”)*

---

### 🕒 3. The browser (client) subscribes to the private channel

* In your frontend JS (with the raw SDK):

  ```js
  const pusher = new Pusher("your-key", {
      cluster: "mt1",
      authEndpoint: "/broadcasting/auth",
      auth: {
          headers: { "X-CSRF-TOKEN": "your_token" }
      }
  });
  const channel = pusher.subscribe("private-transfer-channel.8");
  ```

* This **does not immediately connect** the user to that channel yet — Pusher first checks whether this user is allowed to join.

---

### 🕓 4. Pusher → Laravel (auth request)

* When `pusher.subscribe('private-...')` runs, **Pusher sends a POST request** from the browser to your backend endpoint:

  ```
  POST /broadcasting/auth
  Content-Type: application/x-www-form-urlencoded
  ```

  It includes:

    * The `socket_id` (unique session ID)
    * The channel name (`private-transfer-channel.8`)

* Laravel’s `Broadcast::routes()` automatically handles this request by calling your **authorization callback** in `routes/channels.php`:

  ```php
  Broadcast::channel('transfer-channel.{account_id}', function ($user, $account_id) {
      return Account::where('money_me_user_id', $user->id)
                    ->where('id', $account_id)
                    ->exists();
  });
  
  here when the request from the browser's pusher beams client reaches the backend, 
  this callback is executed, and what it does is the following:
    - it checks whether the currently logged in user ( $user ) has an account with the id that is being requested ( $account_id )
  so essentially it either confirms or denies the ownership of that account by that user.
  if the check passes, it means that client on the browser is allowed to listen to the channel of that specific account id.
  This is done for all 3 accounts of a user
  ```

---

### 🕔 5. Laravel authorizes or denies

* Laravel checks:

    * Is the user authenticated (via session or sanctum)?
    * Does the callback return `true` (authorization granted)?

* If **authorized**:

    * Laravel signs a JSON response with your `PUSHER_APP_SECRET`.
    * Pusher verifies the signature to ensure it’s valid.
    * The client is now **subscribed** to that private channel.

* If **denied**:

    * Laravel returns `403 Unauthorized`.
    * Pusher does **not** subscribe that user to the channel.

---

### 🕕 6. Pusher delivers the event

* When a broadcast event comes in on that channel, Pusher immediately sends it to all clients who are currently subscribed (and authenticated).
* Only authorized clients (e.g., user B with access to account ID `8`) receive the message.
* Your callback fires:

  ```js
  channel.bind('transfer.broadcast', function(data) {
      alert('📩 ' + data.message);
  });
  ```

---

## 🧠 TL;DR Timeline Summary

| Stage | Actor            | Description                             |
| ----- | ---------------- | --------------------------------------- |
| 1     | Laravel          | Broadcasts event to Pusher API          |
| 2     | Pusher           | Stores event for the channel            |
| 3     | Browser          | Calls `pusher.subscribe()`              |
| 4     | Pusher → Laravel | Sends `/broadcasting/auth` request      |
| 5     | Laravel          | Checks channel authorization logic      |
| 6     | Pusher           | Delivers event only to authorized users |

---

### ✅ Optional Tip:

If you want to debug this process:

* Open **Network tab** → Filter by `/broadcasting/auth`
  You’ll see the request Pusher sends and Laravel’s `200 OK` or `403 Forbidden` response.
* On the **Laravel side**, add a `Log::info()` inside your `Broadcast::channel()` callback to confirm it’s running.

---

Would you like me to show you **the raw HTTP flow (with headers and payload)** between the browser, Pusher, and Laravel — so you can see exactly what data each one sends and receives during authentication?


# How pusher channels work:




# How pusher beams works
The client page has a beams client that sends the current user's id to a backend api that checks whether that ID is actually the id
of the currently logged in user.
if it is:
that same endpoint will now make a request to beams servers and get back a token which embeds an encrypted version of the currently logged in user, 
and links that token, meaning links that user's id, to the device from which I am viewing the page.
It will return that token to the broswer.
Now the device has that token, which is what allows it to be deemed as linked to that user.
any device that has that token, will receive offline notifications for sent to that user.

When we want to publish an offline noti, we use the id of the receiver account's money_me_user id,  since the link 
is there, all devices with that token will have receive the offline notification.

- side note: there is also the device interests which acts in a publisher subscriber fashion, where multiple devices subscribe to an interest and 
they all get the offline notification, but we did not use that

Now we have a link `physical device <-> beams token | user id`

- The problem is that I did not implement the de-linking of the device from the token|userId on logout
leaving the device linked to the old user's id.
 
- I will try to fix this
