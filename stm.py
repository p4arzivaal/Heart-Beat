import tkinter as tk
from tkinter import ttk, messagebox
import serial
import serial.tools.list_ports
import threading
import sys
import time
from collections import deque
import matplotlib.pyplot as plt
from matplotlib.backends.backend_tkagg import FigureCanvasTkAgg

# --- KONFIGURASI WARNA & STYLE ---
COLOR_BG = "#121212"        # Background utama (Hitam)
COLOR_PANEL = "#1E1E1E"     # Background panel (Abu gelap)
COLOR_TEXT = "#E0E0E0"      # Teks putih gading
COLOR_ACCENT = "#00E5FF"    # Cyan Neon (Untuk grafik/gauge)
COLOR_DANGER = "#FF4081"    # Pink kemerahan (Untuk disconnect)
FONT_MAIN = ("Segoe UI", 10)
FONT_HEADER = ("Segoe UI", 12, "bold")
FONT_VALUE = ("Segoe UI", 40, "bold")

# --- KONFIGURASI ALAT ---
MAX_DATA_POINTS = 100       # Jumlah titik data pada grafik
BAUD_RATE = 115200
ADC_MAX = 4095

class PotentiometerMonitorApp:
    def __init__(self, root):
        self.root = root
        self.root.title("STM32 ADC Dashboard")
        self.root.geometry("1200x700")
        self.root.config(bg=COLOR_BG)

        # Variables
        self.is_running = False
        self.ser = None
        self.current_adc = 0
        self.y_data = deque([0] * MAX_DATA_POINTS, maxlen=MAX_DATA_POINTS)

        # Style untuk Widget TTK
        self.style = ttk.Style()
        self.style.theme_use('clam')
        self.style.configure("TCombobox", 
                             fieldbackground=COLOR_PANEL, 
                             background=COLOR_PANEL, 
                             foreground="white", 
                             arrowcolor="white")

        # --- LAYOUT UTAMA ---
        # 1. Sidebar (Kiri)
        self.sidebar = tk.Frame(root, width=350, bg=COLOR_PANEL, padx=20, pady=20)
        self.sidebar.pack(side=tk.LEFT, fill=tk.Y)
        self.sidebar.pack_propagate(False)

        # 2. Area Grafik (Kanan)
        self.graph_area = tk.Frame(root, bg=COLOR_BG, padx=20, pady=20)
        self.graph_area.pack(side=tk.RIGHT, fill=tk.BOTH, expand=True)

        # Init Komponen
        self.setup_controls()
        self.setup_gauge()
        self.setup_graph()

        # Mulai Loop GUI Update
        self.update_gui()

    def setup_controls(self):
        # Header
        lbl_title = tk.Label(self.sidebar, text="CONNECTION CONTROL", 
                             font=FONT_HEADER, bg=COLOR_PANEL, fg=COLOR_ACCENT)
        lbl_title.pack(anchor="w", pady=(0, 10))

        # Port Selection
        tk.Label(self.sidebar, text="Select Port:", bg=COLOR_PANEL, fg=COLOR_TEXT, font=FONT_MAIN).pack(anchor="w")
        
        self.port_var = tk.StringVar()
        self.port_combo = ttk.Combobox(self.sidebar, textvariable=self.port_var, font=FONT_MAIN)
        self.port_combo.pack(fill=tk.X, pady=(5, 15))

        # Tombol Container
        btn_frame = tk.Frame(self.sidebar, bg=COLOR_PANEL)
        btn_frame.pack(fill=tk.X)

        # Tombol Refresh
        self.btn_refresh = tk.Button(btn_frame, text="↻ Refresh", command=self.refresh_ports,
                                     bg="#333333", fg="white", relief="flat", padx=10, pady=5)
        self.btn_refresh.pack(side=tk.LEFT, padx=(0, 5))

        # Tombol Connect
        self.btn_connect = tk.Button(btn_frame, text="CONNECT", command=self.toggle_connection,
                                     bg=COLOR_ACCENT, fg="black", font=("Segoe UI", 10, "bold"),
                                     relief="flat", padx=10, pady=5)
        self.btn_connect.pack(side=tk.RIGHT, expand=True, fill=tk.X)

        self.refresh_ports()

    def setup_gauge(self):
        # Separator
        tk.Frame(self.sidebar, height=2, bg="#333").pack(fill=tk.X, pady=30)

        tk.Label(self.sidebar, text="REAL-TIME MONITOR", 
                 font=FONT_HEADER, bg=COLOR_PANEL, fg=COLOR_ACCENT).pack(pady=(0, 20))

        # Canvas untuk Gauge
        self.canvas_width = 300
        self.canvas_height = 200
        self.gauge_canvas = tk.Canvas(self.sidebar, width=self.canvas_width, height=self.canvas_height,
                                      bg=COLOR_PANEL, highlightthickness=0)
        self.gauge_canvas.pack()

        # Gambar Background Gauge (Abu-abu)
        pad = 20
        self.gauge_canvas.create_arc(pad, pad, self.canvas_width-pad, self.canvas_width-pad,
                                     start=0, extent=180, style=tk.ARC,
                                     outline="#333333", width=25)

        # Indikator Aktif (Warna Cyan)
        self.arc_indicator = self.gauge_canvas.create_arc(pad, pad, self.canvas_width-pad, self.canvas_width-pad,
                                                         start=180, extent=0, style=tk.ARC,
                                                         outline=COLOR_ACCENT, width=25)
        
        # Teks Nilai (Tengah)
        self.text_value = self.gauge_canvas.create_text(self.canvas_width/2, self.canvas_height - 30,
                                                        text="0", font=FONT_VALUE, fill="white")
        
        # Label unit
        self.gauge_canvas.create_text(self.canvas_width/2, self.canvas_height - 5,
                                      text="ADC VALUE (12-Bit)", font=("Segoe UI", 10), fill="#888")

    def setup_graph(self):
        # Menggunakan Style Matplotlib Dark
        plt.style.use('dark_background')
        
        # Init Figure
        self.fig, self.ax = plt.subplots(dpi=100)
        self.fig.patch.set_facecolor(COLOR_BG)
        self.ax.set_facecolor(COLOR_BG)

        # Styling Garis
        self.line, = self.ax.plot([], [], lw=2, color=COLOR_ACCENT)
        
        # Styling Grid dan Axis
        self.ax.grid(True, color="#333333", linestyle='--', linewidth=0.5)
        self.ax.spines['bottom'].set_color('#555555')
        self.ax.spines['top'].set_color('none') 
        self.ax.spines['right'].set_color('none')
        self.ax.spines['left'].set_color('#555555')
        
        self.ax.tick_params(axis='x', colors='#888888')
        self.ax.tick_params(axis='y', colors='#888888')

        self.ax.set_title("Potentiometer Signal History", color="white", fontsize=14, pad=20)
        self.ax.set_ylim(0, ADC_MAX + 100)
        self.ax.set_xlim(0, MAX_DATA_POINTS)

        # Integrasi ke Tkinter
        self.canvas_plot = FigureCanvasTkAgg(self.fig, master=self.graph_area)
        self.canvas_plot.get_tk_widget().pack(fill=tk.BOTH, expand=True)

    def refresh_ports(self):
        ports = serial.tools.list_ports.comports()
        port_list = [p.device for p in ports]
        self.port_combo['values'] = port_