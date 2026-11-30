// import { api, web } from "@/shared/api/axios";

// interface LoginPayload {
//   email: string;
//   password: string;
// }

// export const authApi = {
//   // 1. Pede o cookie CSRF para o Laravel inicializar a sessão
//   async getCsrfToken() {
//     await web.get("/sanctum/csrf-cookie");
//   },

//   // 2. Realiza a autenticação
//   async login(payload: LoginPayload) {
//     await this.getCsrfToken();
//     const response = await api.post("/login", payload);
//     return response.data;
//   },

//   // 3. Logout encerra a sessão e invalida o cookie
//   async logout(): Promise<void> {
//     await api.post("/logout");
//   },

//   // 4. Retorna os dados do usuário autenticado atual
//   async me() {
//     const response = await api.get("/user");
//     return response.data;
//   },
// };
import { api, web } from "@/shared/api/axios";

interface LoginPayload {
  email: string;
  password: string;
}

export const authApi = {
  async getCsrfToken() {
    await web.get("/sanctum/csrf-cookie");
  },

  async login(payload: LoginPayload) {
    await this.getCsrfToken();
    const response = await api.post("/login", payload);
    return response.data;
  },

  async logout(): Promise<void> {
    await api.post("/logout");
  },

  async me() {
    const response = await api.get("/user");
    return response.data;
  },
};
