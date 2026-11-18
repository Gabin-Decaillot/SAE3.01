import mysql, { Pool, PoolOptions, ResultSetHeader, RowDataPacket } from "mysql2/promise";

export class Database {
    private static pool: Pool | null = null;

    private static getPool(): Pool {
        if(!Database.pool) {
            const config: PoolOptions = {
                host: process.env.DB_HOST,
                port: Number(process.env.DB_PORT),
                user: process.env.DB_USER,
                password: process.env.DB_PASS,
                database: process.env.DB_NAME,
                connectionLimit: 10,
                enableKeepAlive: true,
            };
    
            Database.pool = mysql.createPool(config);
        }

        return Database.pool;
    }

    public static async query<T extends RowDataPacket[]>(sql: string, params?: any[]): Promise<T> {
        const [rows] = await Database.getPool().query<T>(sql, params);
        return rows;
    }

    public static async queryOne<T extends RowDataPacket>(sql: string, params?: any[]): Promise<T | null> {
        const rows = await Database.query<T[]>(sql, params);
        return rows[0] ?? null;
    }

    public static async execute<T extends RowDataPacket[] | ResultSetHeader>(sql: string, params?: any[]): Promise<T> {
        const [rows] = await Database.getPool().execute<T>(sql, params);
        return rows;
    }

    public static async executeOne<T extends RowDataPacket>(sql: string, params?: any[]): Promise<T | null> {
        const rows = await Database.execute<T[]>(sql, params);
        return rows[0] ?? null;
    }
}