#!/bin/bash

# Remplacez ces valeurs par les vôtres
TRANSPORT_ID=1
LATITUDE=33.9716
LONGITUDE=-6.8498
ESTIMATED_ARRIVAL_TIME="14:30"
CSRF_TOKEN=$(curl -s -c cookies.txt http://127.0.0.1:8000/login | grep -o 'name="_token" value="[^"]*"' | cut -d'"' -f4)

echo "CSRF Token: $CSRF_TOKEN"

# Envoyer la requête POST pour mettre à jour la position
curl -X POST \
  -H "Content-Type: application/x-www-form-urlencoded" \
  -H "X-CSRF-TOKEN: $CSRF_TOKEN" \
  -b cookies.txt \
  -d "latitude=$LATITUDE&longitude=$LONGITUDE&estimated_arrival_time=$ESTIMATED_ARRIVAL_TIME&_token=$CSRF_TOKEN" \
  http://127.0.0.1:8000/transports/$TRANSPORT_ID/update-location

echo -e "\n\nRequête envoyée. Vérifiez la réponse ci-dessus."
