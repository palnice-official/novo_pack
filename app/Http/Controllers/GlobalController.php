<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\GlobalPresence;

class GlobalController extends Controller
{
    public function index()
    {
        $data = GlobalPresence::all();
        return view('admin.GlobalPresence.list', compact('data'));
    }

    public function create()
    {
        $data = GlobalPresence::all();
        return view('admin.GlobalPresence.create', compact('data'));
    }

    public function edit($id)
    {
        $data = GlobalPresence::find($id);
        
        return view('admin.GlobalPresence.edit', compact('data'));

        
    }

    public function store(Request $request)
    {
        // Create a new instance of the Globals model
        $data = new GlobalPresence();
        
        // Fill the model with request data, excluding any file inputs
        $data->fill($request->except('cap_img'));
    
        // Save the new record to the database
        $data->save();
    
        // Redirect with a success message
        return redirect()->route('global.index')->with('success', 'GlobalPresence created successfully.');
    }
    

    public function update(Request $request, $id)
    {
        // Find the record to be updated
        $data = GlobalPresence::find($id);
    
        // Update the model with request data, excluding any file inputs
        $data->update($request->except('cap_img'));
    
        // Redirect with a success message
        return redirect()->route('capability.index')->with('success', 'Capability updated successfully.');
    }
    
   public function destroy($id)
    {
        $data = GlobalPresence::find($id);
        $data->delete();
        return redirect()->route('capability.index',compact('data'));
    }

    public function getCountryCoordinates(Request $request)
    {

     
        // Replace YOUR_API_KEY with your actual Google Maps API key
        $apiKey = 'AIzaSyCQ6sv6gQUTSReaGxkZ9hqkvH2dWtFT1BA';

        $country = $request->input('country');

        $client = new Client();

        try {
            $response = $client->get('https://maps.googleapis.com/maps/api/geocode/json', [
                'query' => [
                    'address' => $country,
                    'key' => $apiKey,
                ]
            ]);
        
            $data = json_decode($response->getBody(), true);
        
            // Check if response status is OK
            if ($data['status'] == 'OK' && isset($data['results'][0]['geometry']['bounds'])) {
                // Extract bounds
                $bounds = $data['results'][0]['geometry']['bounds'];
                
                // Calculate center
                $latitude = ($bounds['northeast']['lat'] + $bounds['southwest']['lat']) / 2;
                $longitude = ($bounds['northeast']['lng'] + $bounds['southwest']['lng']) / 2;
        
                return response()->json([
                    'latitude' => $latitude,
                    'longitude' => $longitude,
                ]);
            } else {
                return response()->json([
                    'error' => 'Unable to retrieve coordinates for the provided country.',
                ], 400);
            }
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'An error occurred while fetching coordinates. Please try again later.',
            ], 500);
        }
        
    }        

}
