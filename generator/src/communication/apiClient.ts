import { LotMesures } from "./formateur";

let token: string | null = null;

async function login(): Promise<void> {
    const response = await fetch(
        `${process.env.API_URL}/generateur/login`,
        {
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify({
                username: process.env.GENERATOR_USERNAME,
                password: process.env.GENERATOR_PASSWORD
            })
        }
    );

    if (!response.ok) {
        throw new Error("Echec de connexion : " + response.status);
    }

    const data = await response.json() as { token: string };

    if (!data.token) {
        throw new Error("L'API n'a pas envoyé de token.");
    }

    token = data.token;
}

export async function envoyerPrelevement<T>(lot: LotMesures<T>): Promise<void> {
    console.log('Envoi de prélèvement');
    console.log(lot);


    if (!token) await login();

    const response = await fetch(
        `${process.env.API_URL}/missions/${lot.id_mission}/mesures`,
        {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "Authorization": `Bearer ${token}`
            },
            body: JSON.stringify(lot)
        }
    );

    if (response.status === 401) {
        token = null;
        throw new Error("Authentification refusée ou token expiré");
    }

    if (!response.ok) {
        const errorBody = await response.text();
        throw new Error(`Erreur d'envoi (${response.status}) : ${errorBody}`);
    }
}