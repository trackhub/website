<?php

namespace App\Controller;

use App\Service\TackHubApi\Client;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;

class Home extends AbstractController
{
    public function index()
    {
        return $this->redirectToRoute('home');
    }

    public function home(Request $request, Client $tackHubClient)
    {
        // improvement: combine these 2 requests in 1r
        $images = $tackHubClient->latestTrackImages($request->getLocale(), 10);
        $placeImages = $tackHubClient->latestPlaceImages($request->getLocale(), 10);

        return $this->render(
            'home/home.html.twig',
            [
                'latestImages' => $images,
                'latestPlaceImages' => $placeImages,
            ]
        );
    }
}
