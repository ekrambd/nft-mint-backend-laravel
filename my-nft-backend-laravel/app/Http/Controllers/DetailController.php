<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Nft;

class DetailController extends Controller
{
    public function nftBlockchainDetails($id)
    {
        try
        {
            $nft = Nft::findOrFail($id);
            $metadata = [
                "name" => $nft->title . " #" . $nft->id,
                "title" => $nft->title,
                "description" => $nft->description,
                "image" => url('/') . '/' . $nft->image,
                "external_url" => url('/'),
                "tokenId" => $nft->token_id,
                "price" => $nft->price . " MATIC",
                "attributes" => [
                    [
                        "trait_type" => "Type",
                        "value" => "Image"
                    ],
                    [
                        "trait_type" => "Price",
                        "value" => $nft->price . " MATIC"
                    ],
                    [
                        "trait_type" => "Category",
                        "value" => $nft->category ?? "General"
                    ],
                    [
                        "trait_type" => "Rarity",
                        "value" => $nft->rarity ?? "Common"
                    ],
                    [
                        "trait_type" => "Release Year",
                        "value" => date("Y")
                    ]
                ]
            ];
            return response()->json($metadata);
        }catch(Exception $e){
            return response()->json(['status'=>false, 'code'=>$e->getCode(), 'message'=>$e->getMessage()],500);
        }
    }
}
