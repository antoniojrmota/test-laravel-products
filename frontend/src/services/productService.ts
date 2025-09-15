export const uploadProductImage = async (id: number, image: File, token: string) => {
  const formData = new FormData();
  formData.append('image', image);
  // Debug: log para garantir que o arquivo está presente
  console.log('Enviando imagem:', image);
  return axios.post(`${API_URL}/${id}/image`, formData, {
    headers: { Authorization: `Bearer ${token}` }
  });
};
import axios from 'axios';

const API_URL = 'http://localhost/api/products';

export const getProducts = async (token: string, page = 1, perPage = 10) => {
  return axios.get(API_URL, {
    headers: { Authorization: `Bearer ${token}` },
    params: { page, per_page: perPage }
  });
};

export const getProduct = async (id: number, token: string) => {
  return axios.get(`${API_URL}/${id}`, {
    headers: { Authorization: `Bearer ${token}` }
  });
};

export const createProduct = async (data: FormData, token: string) => {
  return axios.post(API_URL, data, {
    headers: { Authorization: `Bearer ${token}` }
  });
};

export const updateProduct = async (id: number, data: FormData, token: string) => {
  data.append('_method', 'PUT');
  return axios.post(`${API_URL}/${id}`, data, {
    headers: { Authorization: `Bearer ${token}` }
  });
};

export const deleteProduct = async (id: number, token: string) => {
  return axios.delete(`${API_URL}/${id}`, {
    headers: { Authorization: `Bearer ${token}` }
  });
};
