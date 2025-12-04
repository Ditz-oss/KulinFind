<?php namespace App\Http\Controllers; 
use App\Models\Restaurant; 
use Illuminate\Http\Request; 
class RestaurantController extends Controller {
     public function dashboard() { 
        $restaurants = Restaurant::limit(12)->get(); return view('dashboard', compact('restaurants')); 
    }
    
    public function show($id) {
         $restaurant = Restaurant::findOrFail($id); 
         return view('restaurant-detail', compact('restaurant'));
         } }