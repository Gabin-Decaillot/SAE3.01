import bcrypt from "bcrypt";

async function main() {
    const password = "";

    const saltRounds = 12;
    const passwordHash = await bcrypt.hash(password, saltRounds);

    console.log("Hash du mot de passe :", passwordHash);
}

main();