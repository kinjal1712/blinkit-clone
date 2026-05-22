<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Address;
use Illuminate\Support\Facades\Auth;

class AddressController extends Controller
{
    public function store(Request $request)
    {
        $validated=$request->validate([
            'type'=>'required',
            'name'=>'required|max:50',
            'phone'=>'required|digits:10',
            'address'=>'required',
            'city'=>'required',
            'state'=>'required',
            'pincode'=>'required|digits:6'
        ]);
        $user=auth()->user();

        if($request->boolean('is_default'))
        {
            $user->addresses()->update(['is_default'=>0]);
            $validated['is_default']=1;
        }
        else
        {
            $validated['is_default']=$user->addresses()->count() === 0?1:0;
        }
        $validated['user_id']=$user->id;

        $exists=Address::where('user_id',$user->id)->where('address',$validated['address'])->where('pincode',$validated['pincode'])->exists();
        if($exists)
        {
            return back()->with('error','address already exists');
        }
        Address::create($validated);
        return redirect()->back()->with('success','Address Added Successfully');
    }

    public function destroy(Address $address)
    {
        // Only owner can delete
        abort_if($address->user_id !== auth()->id(), 403);

        $wasDefault = $address->is_default;
        $address->delete();

        // Promote another address to default if deleted one was default
        if ($wasDefault) {
            auth()->user()->addresses()->first()?->update(['is_default' => 1]);
        }

        return redirect()->back()->with('success', 'Address removed.');
    }

    public function setDefault($id)
    {
        $user=auth()->user();
        $user->addresses()->update([
            'is_default'=>0
        ]);
        $address=$user->addresses()->where('id',$id)->firstOrFail();
        $address->update([
            'is_default'=>1
        ]);
        return back();
    }
}
