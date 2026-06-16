@extends('layouts.app')

@section('content')
<div class="container-fluid py-5">
    <div class="row">
        <div class="col-12">
            <h2 class="section-title text-center mb-4">Карта сражений Великой Отечественной войны</h2>
            <p class="text-center mb-4">Нажмите на маркер, чтобы узнать о битве</p>
        </div>
    </div>
    <div class="row">
        <div class="col-12">
            <div id="map" style="height: 600px; width: 100%; border-radius: 16px; box-shadow: 0 5px 20px rgba(0,0,0,0.2);"></div>
        </div>
    </div>
</div>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var map = L.map('map').setView([55.755, 37.617], 4);
        
        L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
            subdomains: 'abcd',
            maxZoom: 19,
            minZoom: 3
        }).addTo(map);
        
        var battles = @json($battles);
        
        var redIcon = L.icon({
            iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-red.png',
            shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.7.1/images/marker-shadow.png',
            iconSize: [25, 41],
            iconAnchor: [12, 41],
            popupAnchor: [1, -34],
            shadowSize: [41, 41]
        });
        
        battles.forEach(function(battle) {
            if (battle.lat && battle.lng) {
                var popupContent = `
                    <div style="min-width: 200px;">
                        <h5 style="color: #1a3a2b; margin-bottom: 10px;">${battle.name}</h5>
                        <p><strong>Даты:</strong> ${battle.start_date || '?'} — ${battle.end_date || '?'}</p>
                        <p><strong>Место:</strong> ${battle.location || 'не указано'}</p>
                        <p><strong>Исход:</strong> ${battle.result || 'не указан'}</p>
                        <a href="/exhibits?battle=${battle.id}" class="btn btn-sm btn-gold" style="margin-top: 10px;">Связанные экспонаты →</a>
                    </div>
                `;
                
                L.marker([battle.lat, battle.lng], {icon: redIcon})
                    .addTo(map)
                    .bindPopup(popupContent);
            }
        });
    });
</script>

<style>
    .section-title {
        color: #1a3a2b;
        font-weight: 600;
    }
    .leaflet-popup-content-wrapper {
        border-radius: 12px;
    }
    .btn-gold {
        background-color: #c9a03d;
        color: #1a1a1a;
        border: none;
        padding: 4px 12px;
        font-size: 12px;
        border-radius: 6px;
        text-decoration: none;
        display: inline-block;
    }
    .btn-gold:hover {
        background-color: #b88a2e;
        color: #1a1a1a;
    }
</style>
@endsection