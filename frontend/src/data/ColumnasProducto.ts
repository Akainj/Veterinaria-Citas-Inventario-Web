import type { Columna } from "@/interfaces/CardColumn";

export const ProductoColumns: Columna[] = [
  { key: 'nombre', label: 'Nombre' },
  { key: 'marca', label: 'Marca' },  
  { key: 'cantidad', label: 'Cantidad' },
  { key: 'medida', label: 'Medida'},      
  { key: 'stock', label: 'Stock' },
  { key: 'precio_compra', label: 'Precio de compra' },
  { key: 'precio_venta', label: 'Precio de venta'}
];