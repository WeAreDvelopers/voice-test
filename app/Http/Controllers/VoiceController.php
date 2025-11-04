<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Http\Request;
use Twilio\Exceptions\RestException;
use Twilio\Rest\Client;

class VoiceController extends Controller
{
  private $account_sid;
  private $auth_token;
  private $from;
  private $client;

  public function __construct() {
    // Twilio credentials
    $this->account_sid = env('ACCOUNT_SID');
    $this->auth_token = env('AUTH_TOKEN');
    //the twilio number you purchased
    $this->from = env('TWILIO_PHONE_NUMBER');

    // Initialize the Programmable Voice API
    $this->client = new Client($this->account_sid, $this->auth_token);
  }

  /**
   * Making an outgoing call
   */
  public function initiateCall(Request $request) {
    // Validate form input
    $request->validate([
      'phone_number' => 'required|string',
    ]);

    try {
      //Lookup phone number to make sure it is valid before initiating call
      $phone_number = $this->client->lookups->v1->phoneNumbers($request->phone_number)->fetch();

      // If phone number is valid and exists
      if($phone_number) {
        // Initiate call and record call
        $call = $this->client->account->calls->create(
          $request->phone_number, // Destination phone number
          $this->from, // Valid Twilio phone number
          array(
              "record" => true,
              "url" => "http://demo.twilio.com/docs/voice.xml")
          );

        if($call) {
          return response()->json([
            'success' => true,
            'message' => 'Call initiated successfully',
            'call_sid' => $call->sid
          ], 200);
        } else {
          return response()->json([
            'success' => false,
            'message' => 'Call failed!'
          ], 500);
        }
      }
    } catch (RestException $rest) {
      return response()->json([
        'success' => false,
        'message' => 'Twilio Error: ' . $rest->getMessage()
      ], 400);
    } catch (Exception $e) {
      return response()->json([
        'success' => false,
        'message' => 'Error: ' . $e->getMessage()
      ], 500);
    }
  }
}