import pandas as pd

print("Procesando Excel...")
df = pd.read_excel('data/DATA_POSTULANTE_DESARROLLADOR.xlsx', sheet_name=None)
print("Hojas encontradas:", list(df.keys()))
