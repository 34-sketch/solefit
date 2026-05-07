# Reports Dashboard - Visual Reference

This document provides a visual description of what the Reports Dashboard looks like and how it's organized.

---

## 📱 Page Layout

```
┌─────────────────────────────────────────────────────────────────┐
│  SOLEFIT Admin                    [View Store] [Logout]         │
└─────────────────────────────────────────────────────────────────┘
┌──────────┬──────────────────────────────────────────────────────┐
│          │  Reports Dashboard                                   │
│ Sidebar  │  Visual analytics and insights for sales, orders...  │
│          │                                                       │
│ • Dash   │  ┌──────────┐ ┌──────────┐ ┌──────────┐ ┌─────────┐│
│ • Prod   │  │ 💰 Total │ │ 📅 Month │ │ 🛒 Total │ │ ⚠️ Low  ││
│ • Orders │  │  Sales   │ │  Sales   │ │  Orders  │ │  Stock  ││
│ • REPORT │  │ $45,678  │ │ $3,456   │ │   264    │ │   12    ││
│          │  └──────────┘ └──────────┘ └──────────┘ └─────────┘│
│          │                                                       │
│          │  ┌─────────────────────────────────────────────────┐│
│          │  │ 📈 Sales Overview (Last 30 Days)                ││
│          │  │                                                 ││
│          │  │     [Line Chart with filled area]               ││
│          │  │                                                 ││
│          │  └─────────────────────────────────────────────────┘│
│          │                                                       │
│          │  ┌──────────────────────┐ ┌──────────────────────┐ │
│          │  │ 📊 Order Status      │ │ 📦 Inventory Levels  │ │
│          │  │    Distribution      │ │    (Top 15 Products) │ │
│          │  │                      │ │                      │ │
│          │  │  [Vertical Bar Chart]│ │ [Horizontal Bars]    │ │
│          │  │                      │ │                      │ │
│          │  └──────────────────────┘ └──────────────────────┘ │
│          │                                                       │
│          │  ┌─────────────────────────────────────────────────┐│
│          │  │ ℹ️ Report Information                           ││
│          │  │ • Sales Overview: Shows daily sales...          ││
│          │  │ • Order Status: Displays count of orders...     ││
│          │  └─────────────────────────────────────────────────┘│
└──────────┴──────────────────────────────────────────────────────┘
```

---

## 🎨 Color Scheme

### Dark Theme Colors:
```
Background:       #0c0c0c (Very dark gray)
Card Background:  #141414 (Dark gray)
Border:           rgba(255,255,255,.08) (Subtle white)
Text:             #fafafa (Almost white)
Text Muted:       #d4d4d4 (Light gray)
Accent:           #ff3d00 (Bright orange-red)
Accent Hover:     #e63500 (Darker orange-red)
```

### Chart Colors:
```
Sales Line:       #ff3d00 (Orange-red)
Sales Fill:       rgba(255, 61, 0, 0.1) (Transparent orange)

Order Status Colors:
  Pending:        rgba(255, 193, 7, 0.7)   (Yellow)
  Paid:           rgba(76, 175, 80, 0.7)   (Green)
  Processing:     rgba(33, 150, 243, 0.7)  (Blue)
  Shipped:        rgba(156, 39, 176, 0.7)  (Purple)
  Completed:      rgba(76, 175, 80, 0.9)   (Dark Green)
  Cancelled:      rgba(244, 67, 54, 0.7)   (Red)

Inventory Colors:
  Low Stock:      rgba(244, 67, 54, 0.7)   (Red - < 10)
  Medium Stock:   rgba(255, 193, 7, 0.7)   (Orange - < 20)
  Good Stock:     rgba(76, 175, 80, 0.7)   (Green - ≥ 20)
```

---

## 📊 Chart Examples

### 1. Sales Overview Chart (Line Chart)

```
Sales Overview (Last 30 Days)
┌─────────────────────────────────────────────────────────┐
│ $800 ┤                                    ╭─╮            │
│      │                                   ╱   ╲           │
│ $600 ┤                          ╭───────╯     ╰─╮       │
│      │                         ╱                 ╲      │
│ $400 ┤              ╭─────────╯                   ╰─╮   │
│      │             ╱                                 ╲  │
│ $200 ┤    ╭───────╯                                   ╰─│
│      │   ╱                                              │
│   $0 ┼──┴────────────────────────────────────────────── │
│      Apr 8  Apr 15  Apr 22  Apr 29  May 6              │
└─────────────────────────────────────────────────────────┘
```

**Features**:
- Smooth curved line (tension: 0.4)
- Filled area under the line
- Hover tooltips: "Sales: $450.00"
- X-axis: Dates (rotated 45°)
- Y-axis: Dollar amounts

---

### 2. Order Status Distribution (Bar Chart)

```
Order Status Distribution
┌─────────────────────────────────────────────────────────┐
│ 160 ┤                                                    │
│     │                                                    │
│ 120 ┤                                        ███         │
│     │                                        ███         │
│  80 ┤           ███                          ███         │
│     │           ███                          ███         │
│  40 ┤    ███    ███    ███    ███           ███    ███  │
│     │    ███    ███    ███    ███           ███    ███  │
│   0 ┼────███────███────███────███───────────███────███──│
│     │  Pending Paid  Proc  Ship          Compl  Cancel  │
└─────────────────────────────────────────────────────────┘
```

**Color Mapping**:
- Pending: 🟡 Yellow (15 orders)
- Paid: 🟢 Green (42 orders)
- Processing: 🔵 Blue (18 orders)
- Shipped: 🟣 Purple (25 orders)
- Completed: 🟢 Dark Green (156 orders)
- Cancelled: 🔴 Red (8 orders)

---

### 3. Inventory Levels (Horizontal Bar Chart)

```
Inventory Levels (Top 15 Products)
┌─────────────────────────────────────────────────────────┐
│ Nike Air Max 270        ▓▓▓ 3                          │ 🔴
│ Adidas Ultraboost 22    ▓▓▓▓▓ 5                        │ 🔴
│ Puma RS-X               ▓▓▓▓▓▓▓ 7                      │ 🔴
│ New Balance 990v5       ▓▓▓▓▓▓▓▓ 8                     │ 🔴
│ Reebok Classic          ▓▓▓▓▓▓▓▓▓ 9                    │ 🔴
│ Converse Chuck Taylor   ▓▓▓▓▓▓▓▓▓▓▓ 11                 │ 🟠
│ Vans Old Skool          ▓▓▓▓▓▓▓▓▓▓▓▓▓ 13               │ 🟠
│ Asics Gel-Kayano        ▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓ 15             │ 🟠
│ Saucony Ride            ▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓ 17           │ 🟠
│ Brooks Ghost            ▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓ 19         │ 🟠
│ Hoka One One            ▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓ 21       │ 🟢
│ Under Armour HOVR       ▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓ 23     │ 🟢
│ Mizuno Wave             ▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓ 25   │ 🟢
│ Salomon Speedcross      ▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓ 27 │ 🟢
│ On Running Cloud        ▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓ 29│ 🟢
└─────────────────────────────────────────────────────────┘
                0    5    10   15   20   25   30
```

**Legend**:
- 🔴 Red: Low Stock (< 10 units) - **URGENT**
- 🟠 Orange: Medium Stock (< 20 units) - **MONITOR**
- 🟢 Green: Good Stock (≥ 20 units) - **HEALTHY**

---

## 📋 Summary Cards Detail

### Card 1: Total Sales
```
┌─────────────────────────┐
│ Total Sales         💰  │
│                         │
│ $45,678.50              │
│                         │
└─────────────────────────┘
```

### Card 2: Monthly Sales
```
┌─────────────────────────┐
│ Monthly Sales       📅  │
│                         │
│ $3,456.75               │
│                         │
└─────────────────────────┘
```

### Card 3: Total Orders
```
┌─────────────────────────┐
│ Total Orders        🛒  │
│                         │
│ 264                     │
│ 15 pending              │
└─────────────────────────┘
```

### Card 4: Low Stock Items
```
┌─────────────────────────┐
│ Low Stock Items     ⚠️  │
│                         │
│ 12                      │
│ of 85 products          │
└─────────────────────────┘
```

---

## 🖱️ Interactive Elements

### Hover Tooltips

**Sales Chart Tooltip**:
```
┌─────────────────────┐
│ May 5               │
│ Sales: $450.00      │
└─────────────────────┘
```

**Orders Chart Tooltip**:
```
┌─────────────────────┐
│ Completed           │
│ Orders: 156         │
└─────────────────────┘
```

**Inventory Chart Tooltip**:
```
┌─────────────────────┐
│ Nike Air Max 270    │
│ Stock: 3 units      │
└─────────────────────┘
```

---

## 📱 Responsive Behavior

### Desktop (> 768px):
```
┌────────────────────────────────────────────────────┐
│  [Card 1]  [Card 2]  [Card 3]  [Card 4]           │
│                                                    │
│  [Sales Chart - Full Width]                       │
│                                                    │
│  [Orders Chart - 50%]  [Inventory Chart - 50%]    │
└────────────────────────────────────────────────────┘
```

### Tablet (768px - 992px):
```
┌────────────────────────────────────┐
│  [Card 1]  [Card 2]                │
│  [Card 3]  [Card 4]                │
│                                    │
│  [Sales Chart - Full Width]        │
│                                    │
│  [Orders Chart - Full Width]       │
│                                    │
│  [Inventory Chart - Full Width]    │
└────────────────────────────────────┘
```

### Mobile (< 768px):
```
┌──────────────────────┐
│  [Card 1]            │
│  [Card 2]            │
│  [Card 3]            │
│  [Card 4]            │
│                      │
│  [Sales Chart]       │
│                      │
│  [Orders Chart]      │
│                      │
│  [Inventory Chart]   │
└──────────────────────┘
```

---

## 🎯 Visual Hierarchy

### Priority Levels:

**Level 1 (Highest)**: Summary Cards
- Large numbers
- Icons for quick recognition
- Positioned at top

**Level 2**: Sales Overview Chart
- Full width for prominence
- Trend visualization
- Primary business metric

**Level 3**: Orders & Inventory Charts
- Side-by-side layout
- Equal importance
- Operational metrics

**Level 4**: Information Section
- Explanatory text
- Lower visual weight
- Reference material

---

## 🎨 Typography

### Font Hierarchy:
```
Page Title:        32px, Bold, #fafafa
Section Titles:    24px, Semi-bold, #fafafa
Card Values:       28px, Bold, #fafafa
Card Labels:       14px, Regular, #d4d4d4
Body Text:         16px, Regular, #d4d4d4
Small Text:        12px, Regular, #d4d4d4
```

### Font Family:
- Primary: `'Inter', sans-serif`
- Fallback: System fonts

---

## 🔲 Spacing & Layout

### Grid System:
- Container: Bootstrap fluid container
- Sidebar: 2 columns (col-md-2)
- Main Content: 10 columns (col-md-10)
- Cards: 3 columns each (col-md-3)
- Charts: 6 columns each (col-md-6) or 12 (full width)

### Padding & Margins:
```
Card Padding:      1.5rem (24px)
Section Margin:    2rem (32px)
Card Margin:       1rem (16px)
Chart Height:      300px
Border Radius:     12px (cards), 8px (buttons)
```

---

## 🎭 Visual States

### Navigation Link States:

**Default**:
```
┌─────────────────────┐
│ 📊 Reports          │  (Gray text)
└─────────────────────┘
```

**Hover**:
```
┌─────────────────────┐
│ 📊 Reports          │  (Orange text, light background)
└─────────────────────┘
```

**Active**:
```
┌─────────────────────┐
│ 📊 Reports          │  (Orange text, orange background)
└─────────────────────┘
```

---

## 📊 Data Visualization Best Practices

### Applied Principles:

1. **Color Consistency**:
   - Same colors for same data types
   - Semantic colors (red = urgent, green = good)

2. **Clear Labels**:
   - All axes labeled
   - Units shown ($, units)
   - Dates formatted consistently

3. **Appropriate Chart Types**:
   - Line chart for trends over time
   - Bar chart for comparisons
   - Horizontal bars for long labels

4. **Interactive Feedback**:
   - Hover tooltips for details
   - Formatted values
   - Context-aware information

5. **Accessibility**:
   - High contrast colors
   - Clear typography
   - Semantic HTML structure

---

## 🖼️ Icon Usage

### Font Awesome Icons:

```
💰 fa-dollar-sign      → Total Sales
📅 fa-calendar-alt     → Monthly Sales
🛒 fa-shopping-cart    → Total Orders
⚠️ fa-exclamation-triangle → Low Stock
📈 fa-chart-line       → Sales Chart
📊 fa-chart-bar        → Orders Chart
📦 fa-boxes            → Inventory Chart
ℹ️ fa-info-circle      → Information
```

---

## 🎬 Animation & Transitions

### Subtle Animations:

**Chart Rendering**:
- Smooth animation on load (0.5s)
- Easing: ease-in-out

**Hover Effects**:
- Transition: 0.2s
- Scale: 1.05 on hover (buttons)
- Color fade: 0.2s

**Navigation**:
- Background fade: 0.2s
- Color transition: 0.2s

---

## 📐 Dimensions Reference

### Component Sizes:

```
Summary Card:        ~250px × 120px
Sales Chart:         Full width × 300px
Orders Chart:        50% width × 300px
Inventory Chart:     50% width × 300px
Sidebar:             ~200px width
Main Content:        Remaining width
```

### Breakpoints:

```
Mobile:    < 768px
Tablet:    768px - 991px
Desktop:   992px - 1199px
Large:     ≥ 1200px
```

---

## 🎨 Design Tokens

### CSS Variables Used:

```css
--bg: #0c0c0c
--bg-card: #141414
--border: rgba(255,255,255,.08)
--text: #fafafa
--text-muted: #d4d4d4
--accent: #ff3d00
--accent-hover: #e63500
--radius-md: 8px
--radius-lg: 12px
```

---

## 📸 Screenshot Descriptions

### Full Page View:
- Dark theme throughout
- Clean, modern design
- Professional appearance
- Easy to scan
- Clear visual hierarchy

### Mobile View:
- Stacked layout
- Touch-friendly
- Readable charts
- Scrollable content
- Maintained functionality

---

## ✨ Visual Polish

### Details That Matter:

1. **Consistent Spacing**: All elements aligned to grid
2. **Subtle Shadows**: Cards have slight elevation
3. **Smooth Borders**: Rounded corners throughout
4. **Icon Alignment**: Icons vertically centered with text
5. **Color Harmony**: Limited palette, consistent usage
6. **Typography Scale**: Clear hierarchy, readable sizes
7. **White Space**: Generous padding, not cramped
8. **Loading States**: Smooth chart rendering
9. **Error States**: Graceful handling of no data
10. **Accessibility**: High contrast, semantic markup

---

## 🎯 Visual Goals Achieved

✅ **Professional**: Enterprise-grade appearance  
✅ **Modern**: Contemporary design patterns  
✅ **Clean**: Minimal clutter, focused content  
✅ **Intuitive**: Self-explanatory interface  
✅ **Consistent**: Matches existing admin theme  
✅ **Responsive**: Works on all devices  
✅ **Accessible**: High contrast, clear labels  
✅ **Interactive**: Engaging hover effects  
✅ **Informative**: Data-rich visualizations  
✅ **Actionable**: Clear insights for decisions  

---

**This visual reference helps you understand what the Reports Dashboard looks like without needing to see actual screenshots!**

---

**Last Updated**: May 7, 2026  
**Version**: 1.0.0
