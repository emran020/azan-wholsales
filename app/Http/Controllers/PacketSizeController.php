<?php

namespace App\Http\Controllers;

use App\Models\PacketSize;
use Illuminate\Http\Request;

class PacketSizeController extends Controller
{
     function __construct()
    {
        $this->middleware('permission:packet-size-list|packet-size-create|packet-size-edit|packet-size-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:packet-size-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:packet-size-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:packet-size-delete', ['only' => ['destroy']]);
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $per_page = \Request::get('per_page') ?: 10;

        $packetsize = PacketSize::orderBy('id', 'DESC')->paginate($per_page);
        return view('admin.pages.settings.packetsize.index', compact('packetsize'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // return $request->all();

        $this-> validate($request, [
            'name' => 'required',
            'price' => 'required',
        ]);
        
        $packetsize = [
            'name' => $request->name,
            'price' => $request->price,
            'status' => 1,
        ];

        PacketSize::create($packetsize);
        return redirect()->route('admin.packetsize.index')->with('success', 'Packet Size Created successfully!');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit( Request $request,$id)
    {
          if ($request->ajax()) {
            $id = $request->id;
            $packetsize = PacketSize::findOrFail($id);
            $view = view('admin.pages.settings.packetsize.updateform', compact('packetsize'))->render();
            return response()->json(['html' => $view]);
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        // return $request->all();
        
        $this -> validate($request, [
            'name' => 'required',
            'price' => 'required',
        ]);

        $packetsize = [
            'name' => $request->name,
            'price' => $request->price,
        ];

        PacketSize::where('id', $id)->update($packetsize);
        return redirect()->route('admin.packetsize.index')->with('info', 'packet Price Updated Successfully!');

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $packetsize = PacketSize::findOrFail($id);
        
        PacketSize::destroy($id);
        return redirect()->back()->with('error', 'Packet Price Deleted successfully!');
    }


    public function status($id)
    {
        $size = PacketSize::find($id);
        if ($size->status == 0) {
            PacketSize::where('id', $id)->update(['status'=>1]);
        } else {
            PacketSize::where('id', $id)->update(['status'=>0]);
        }
        return redirect()->route('admin.packetsize.index')->with('success', 'Packet Size Update successfully!');
    }

}