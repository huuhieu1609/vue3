<template>
    <div class="homepage-container">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
        
        <!-- Decorative Side Effects - Optimized -->
        <div class="side-decorations">
            <div class="decoration-left">
                <div class="floating-shape shape-1"></div>
                <div class="gradient-orb orb-1"></div>
                <!-- Geometric Pattern Left -->
                <div class="geometric-pattern pattern-left"></div>
            </div>
            <div class="decoration-right">
                <div class="floating-shape shape-4"></div>
                <div class="gradient-orb orb-3"></div>
                <!-- Geometric Pattern Right -->
                <div class="geometric-pattern pattern-right"></div>
            </div>
        </div>
        
        <!-- Hero Section -->
        <div class="hero-section mb-5 fade-in">
            <div class="container-fluid px-4">
                <div class="row g-4">
                    <div class="col-lg-9">
                        <div id="carouselExampleIndicators" class="carousel slide hero-carousel" data-bs-ride="carousel">
                            <div class="carousel-indicators">
                                <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0"
                                    class="active" aria-current="true" aria-label="Slide 1"></button>
                                <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1"
                                    aria-label="Slide 2"></button>
                                <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2"
                                    aria-label="Slide 3"></button>
                            </div>
                            <div class="carousel-inner">
                                <div class="carousel-item active" data-bs-interval="4000">
                                    <div class="hero-slide">
                                        <img src="https://images.unsplash.com/photo-1496181133206-80ce9b88a853?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2071&q=80"
                                            class="hero-image" alt="MacBook Pro">
                                        <div class="hero-overlay">
                                            <div class="hero-content">
                                                <h2 class="hero-title">MacBook Pro M3</h2>
                                                <p class="hero-subtitle">Hiệu năng vượt trội, thiết kế sang trọng</p>
                                                <button class="btn btn-primary btn-lg hero-btn">
                                                    <span>Mua ngay</span>
                                                    <i class="fa-solid fa-arrow-right ms-2"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="carousel-item" data-bs-interval="4000">
                                    <div class="hero-slide">
                                        <img src="https://images.unsplash.com/photo-1510557880182-3d4d3cba35a5?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80"
                                            class="hero-image" alt="iPhone 15">
                                        <div class="hero-overlay">
                                            <div class="hero-content">
                                                <h2 class="hero-title">iPhone 15 Pro</h2>
                                                <p class="hero-subtitle">Công nghệ A17 Pro chip mạnh mẽ</p>
                                                <button class="btn btn-primary btn-lg hero-btn">
                                                    <span>Khám phá</span>
                                                    <i class="fa-solid fa-arrow-right ms-2"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="carousel-item" data-bs-interval="4000">
                                    <div class="hero-slide">
                                        <img src="https://images.unsplash.com/photo-1583394838336-acd977736f90?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80"
                                            class="hero-image" alt="Gaming Setup">
                                        <div class="hero-overlay">
                                            <div class="hero-content">
                                                <h2 class="hero-title">Gaming Setup</h2>
                                                <p class="hero-subtitle">Trải nghiệm game đỉnh cao với RTX 4090</p>
                                                <button class="btn btn-primary btn-lg hero-btn">
                                                    <span>Tìm hiểu</span>
                                                    <i class="fa-solid fa-arrow-right ms-2"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>  
                            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators"
                                data-bs-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Previous</span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators"
                                data-bs-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Next</span>
                            </button>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="hero-sidebar">
                            <div class="sidebar-card mb-3">
                                <div class="sidebar-image">
                                    <img src="https://images.unsplash.com/photo-1544244015-0df4b3ffc6b0?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80"
                                        class="img-fluid" alt="iPad Pro">
                                    <div class="sidebar-overlay">
                                        <div class="sidebar-content">
                                            <h5>iPad Pro M2</h5>
                                            <p class="sidebar-discount">Giảm giá 30%</p>
                                            <button class="btn btn-sm btn-light mt-2">Xem ngay</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="sidebar-card">
                                <div class="sidebar-image">
                                    <img src="https://images.unsplash.com/photo-1523275335684-37898b6baf30?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80"
                                        class="img-fluid" alt="Apple Watch">
                                    <div class="sidebar-overlay">
                                        <div class="sidebar-content">
                                            <h5>Apple Watch</h5>
                                            <p class="sidebar-discount">Miễn phí ship</p>
                                            <button class="btn btn-sm btn-light mt-2">Xem ngay</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Categories Section -->
        <div class="categories-section mb-5 slide-in-left">
            <div class="container-fluid px-4">
                <div class="row">
                    <div class="col-12">
                        <div class="section-header text-center mb-5">
                            <h2 class="section-title">
                                <i class="fa-solid fa-layer-group me-2"></i>
                                Danh mục sản phẩm
                            </h2>
                            <p class="section-subtitle">Khám phá các sản phẩm theo danh mục</p>
                        </div>
                        <div class="categories-grid">
                            <router-link v-for="(value, index) in list_danh_muc" :key="index" :to="`/danh-muc-san-pham/` + value.id + `-` + value.slug_danh_muc" class="category-item category-link">
                                <div class="category-card">
                                    <div class="category-icon">
                                        <span v-html="value.icon_danh_muc"></span>
                                    </div>
                                    <div class="category-name">{{ value.ten_danh_muc }}</div>
                                </div>
                            </router-link>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Flash Sale Section -->
        <div class="flash-sale-section mb-5 slide-in-right">
            <div class="container-fluid px-4">
                <div class="section-header">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="section-title-wrapper">
                            <h2 class="section-title">
                                <i class="fa-solid fa-bolt text-warning me-2"></i>
                                FLASH SALE
                            </h2>
                            <p class="section-subtitle">Ưu đãi có thời hạn - Đừng bỏ lỡ!</p>
                        </div>
                        <a href="#" class="view-all-btn">
                            Xem tất cả <i class="fa-solid fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
                <div class="products-grid">
                    <router-link v-for="(value, index) in list_flash_sale" :key="index" :to="`/chi-tiet-san-pham/` + value.id + `-` + value.slug_san_pham" class="product-card">
                        <div class="product-image-wrapper">
                            <img v-bind:src="value.hinh_anh" class="product-image" alt="Product">
                            <div class="product-badge">
                                <span class="badge bg-warning text-dark">Sale</span>
                            </div>
                            <div class="product-overlay">
                                <button class="btn btn-primary btn-sm quick-view-btn" @click.stop.prevent>
                                    <i class="fa-solid fa-eye me-1"></i> Xem nhanh
                                </button>
                            </div>
                        </div>
                        <div class="product-info">
                            <h6 class="product-title">
                                {{ value.ten_san_pham }}
                            </h6>
                            <div class="product-rating">
                                <div class="stars">
                                    <i v-for="items in value.sao_danh_gia" :key="items" class="fa-solid fa-star text-warning"></i>
                                    <i v-for="items in (5 - value.sao_danh_gia)" :key="items" class="fa-regular fa-star"></i>
                                </div>
                                <span class="rating-text">4.2(182)</span>
                            </div>
                            <div class="product-price">
                                <span class="old-price">{{ value.gia_ban }}</span>
                                <span class="new-price">{{ value.gia_khuyen_mai }}</span>
                            </div>
                        </div>
                    </router-link>
                </div>
            </div>
        </div>
        <!-- Banner Section -->
        <div class="banner-section mb-5">
            <div class="container-fluid px-4">
                <div id="carouselExampleInterval" class="carousel slide banner-carousel" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        <div class="carousel-item active" data-bs-interval="5000">
                            <div class="banner-slide">
                                <div id="particles-banner"></div>
                                <img src="https://images.unsplash.com/photo-1558618666-fcd25c85cd64?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80" class="banner-image" alt="Electronics Store">
                                <div class="banner-overlay">
                                    <div class="banner-content">
                                        <h3 class="banner-title">Cửa hàng điện tử</h3>
                                        <p class="banner-text">Sản phẩm chính hãng, giá tốt nhất</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="carousel-item" data-bs-interval="5000">
                            <div class="banner-slide">
                                <img src="https://images.unsplash.com/photo-1560472354-b33ff0c44a43?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2126&q=80" class="banner-image" alt="Camera Equipment">
                                <div class="banner-overlay">
                                    <div class="banner-content">
                                        <h3 class="banner-title">Camera & Lens</h3>
                                        <p class="banner-text">Chụp ảnh chuyên nghiệp</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleInterval"
                        data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleInterval"
                        data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>
            </div>
        </div>
        <!-- Featured Products Section -->
        <div class="featured-products-section mb-5 fade-in">
            <div class="container-fluid px-4">
                <div class="section-header">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="section-title-wrapper">
                            <h2 class="section-title">
                                <i class="fa-solid fa-fire text-danger me-2"></i>
                                SẢN PHẨM NỔI BẬT
                            </h2>
                            <p class="section-subtitle">Những sản phẩm được yêu thích nhất</p>
                        </div>
                        <a href="#" class="view-all-btn">
                            Xem tất cả <i class="fa-solid fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
                <div class="products-grid">
                    <router-link v-for="(value, index) in list_noi_bat" :key="index" :to="`/chi-tiet-san-pham/` + value.id + `-` + value.slug_san_pham" class="product-card">
                        <div class="product-image-wrapper">
                            <img v-bind:src="value.hinh_anh" class="product-image" alt="Product">
                            <div class="product-badge">
                                <span class="badge bg-danger">Nổi Bật</span>
                            </div>
                            <div class="product-overlay">
                                <button class="btn btn-primary btn-sm quick-view-btn" @click.stop.prevent>
                                    <i class="fa-solid fa-eye me-1"></i> Xem nhanh
                                </button>
                            </div>
                        </div>
                        <div class="product-info">
                            <h6 class="product-title">
                                {{ value.ten_san_pham }}
                            </h6>
                            <div class="product-rating">
                                <div class="stars">
                                    <i v-for="items in value.sao_danh_gia" :key="items" class="fa-solid fa-star text-warning"></i>
                                    <i v-for="items in (5 - value.sao_danh_gia)" :key="items" class="fa-regular fa-star"></i>
                                </div>
                                <span class="rating-text">4.2(182)</span>
                            </div>
                            <div class="product-price">
                                <span class="old-price">{{ value.gia_ban }}</span>
                                <span class="new-price">{{ value.gia_khuyen_mai }}</span>
                            </div>
                        </div>
                    </router-link>
                </div>
            </div>
        </div>

        <!-- New Products Section -->
        <div class="new-products-section mb-5 slide-in-left">
            <div class="container-fluid px-4">
                <div class="section-header">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="section-title-wrapper">
                            <h2 class="section-title">
                                <i class="fa-solid fa-sparkles text-success me-2"></i>
                                SẢN PHẨM MỚI
                            </h2>
                            <p class="section-subtitle">Những sản phẩm mới nhất vừa được cập nhật</p>
                        </div>
                        <a href="#" class="view-all-btn">
                            Xem tất cả <i class="fa-solid fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
                <div class="products-grid">
                    <router-link v-for="(value, index) in list_new" :key="index" :to="`/chi-tiet-san-pham/` + value.id + `-` + value.slug_san_pham" class="product-card">
                        <div class="product-image-wrapper">
                            <img v-bind:src="value.hinh_anh" class="product-image" alt="Product">
                            <div class="product-badge">
                                <span class="badge bg-success">New</span>
                            </div>
                            <div class="product-overlay">
                                <button class="btn btn-primary btn-sm quick-view-btn" @click.stop.prevent>
                                    <i class="fa-solid fa-eye me-1"></i> Xem nhanh
                                </button>
                            </div>
                        </div>
                        <div class="product-info">
                            <h6 class="product-title">
                                {{ value.ten_san_pham }}
                            </h6>
                            <div class="product-rating">
                                <div class="stars">
                                    <i v-for="items in value.sao_danh_gia" :key="items" class="fa-solid fa-star text-warning"></i>
                                    <i v-for="items in (5 - value.sao_danh_gia)" :key="items" class="fa-regular fa-star"></i>
                                </div>
                                <span class="rating-text">4.2(182)</span>
                            </div>
                            <div class="product-price">
                                <span class="old-price">{{ value.gia_ban }}</span>
                                <span class="new-price">{{ value.gia_khuyen_mai }}</span>
                            </div>
                        </div>
                    </router-link>
                </div>
            </div>
        </div>
    </div>
</template>
<script>
import { onMounted, ref, defineComponent, onBeforeUnmount } from 'vue';
import axios from 'axios';

export default defineComponent({
  name: 'CozeChat',
  data() {
        return {
            list_danh_muc: [],
            list_flash_sale: [],
            list_noi_bat: [],
            list_new: [],
        }
    },
  components: {
    AiAdvisoryNotification: {
      template: `
          <div class="fixed bottom-24 right-4 z-50 max-w-xs bg-white shadow-lg rounded-lg p-4 border flex items-start">
            <MessageCircleQuestion class="text-blue-600 mr-3 flex-shrink-0" size="24" />
            <div>
              <p class="text-sm font-medium text-gray-900 mb-2">Tư vấn bằng Ai</p>
            </div>
          </div>
        `,
    },
  },
  mounted() {
        this.loadDataDanhMuc();
        this.loadDataSanPhamFlashSale();
        this.loadDataSanPhamNoiBat();
        this.loadDataSanPhamNew();
    },
    methods: {
        loadDataSanPhamNew() {
            axios
                .get("http://127.0.0.1:8000/api/san-pham/data-new")
                .then((res) => {
                    this.list_new = res.data.data;
                });
        },
        loadDataSanPhamNoiBat() {
            axios
                .get("http://127.0.0.1:8000/api/san-pham/data-noi-bat")
                .then((res) => {
                    this.list_noi_bat = res.data.data;
                });
        },
        loadDataSanPhamFlashSale() {
            axios
                .get("http://127.0.0.1:8000/api/san-pham/data-flash-sale")
                .then((res) => {
                    this.list_flash_sale = res.data.data;
                });
        },
        loadDataDanhMuc() {
            axios
                .get("http://127.0.0.1:8000/api/danh-muc/data-open")
                .then((res) => {
                    this.list_danh_muc = res.data.data;
                });
        },
    },
  setup() {
    const isCozeLoaded = ref(false);
    const isAdminDashboard = ref(window.location.pathname === "/");
    let particlesInstance = null;

    onMounted(() => {
      // Load Coze SDK
      const script = document.createElement('script');
      script.src = 'https://sf-cdn.coze.com/obj/unpkg-va/flow-platform/chat-app-sdk/1.0.0-beta.4/libs/oversea/index.js';
      script.async = true;

      script.onload = () => {
        if (window.CozeWebSDK) {
          new window.CozeWebSDK.WebChatClient({
            config: {
              bot_id: '7456995142441353234',
            },
            componentProps: {
              title: 'Chat AI',
            },
          });
          isCozeLoaded.value = true;
          
          // Điều chỉnh vị trí chatbot Coze sau khi load
          setTimeout(() => {
            const adjustCozePosition = () => {
              // Tìm tất cả các element có thể là Coze chatbot
              const cozeElements = document.querySelectorAll(
                '[class*="coze"], [id*="coze"], iframe[src*="coze"], [data-coze]'
              );
              
              cozeElements.forEach((el) => {
                const style = window.getComputedStyle(el);
                if (style.position === 'fixed' && (style.bottom === '20px' || style.bottom === '0px')) {
                  el.style.bottom = '120px';
                  el.style.right = '20px';
                  el.style.zIndex = '9998';
                }
              });
              
              // Tìm các element có style inline với position fixed và bottom
              document.querySelectorAll('*').forEach((el) => {
                if (el.style && el.style.position === 'fixed') {
                  const bottom = el.style.bottom;
                  if (bottom && (bottom.includes('20px') || bottom.includes('0px'))) {
                    // Kiểm tra xem có phải là Coze không (không phải chatbox-wrapper)
                    if (!el.classList.contains('chatbox-wrapper') && 
                        !el.closest('.chatbox-wrapper') &&
                        (el.querySelector('iframe[src*="coze"]') || 
                         el.className.includes('coze') ||
                         el.id.includes('coze'))) {
                      el.style.bottom = '120px';
                      el.style.zIndex = '9998';
                    }
                  }
                }
              });
            };
            
            // Chạy ngay lập tức
            adjustCozePosition();
            
            // Chạy lại sau 1 giây để đảm bảo
            setTimeout(adjustCozePosition, 1000);
            
            // Theo dõi DOM changes để điều chỉnh khi Coze render
            const observer = new MutationObserver(adjustCozePosition);
            observer.observe(document.body, {
              childList: true,
              subtree: true,
              attributes: true,
              attributeFilter: ['style', 'class', 'id']
            });
          }, 500);
        }
      };

      script.onerror = () => {
        console.error('Failed to load Coze SDK');
      };

      document.body.appendChild(script);

      // Initialize particles.js for banner
      import('particles.js').then((module) => {
        // particles.js attaches to window.particlesJS when loaded
        // Wait a bit for the script to attach to window
        setTimeout(() => {
          const particlesElement = document.getElementById('particles-banner');
          if (particlesElement && window.particlesJS) {
            window.particlesJS('particles-banner', {
            particles: {
              number: {
                value: 50,
                density: {
                  enable: true,
                  value_area: 800
                }
              },
              color: {
                value: '#ffffff'
              },
              shape: {
                type: 'circle',
                stroke: {
                  width: 0,
                  color: '#000000'
                }
              },
              opacity: {
                value: 0.5,
                random: true,
                anim: {
                  enable: false,
                  speed: 1,
                  opacity_min: 0.1,
                  sync: false
                }
              },
              size: {
                value: 3,
                random: true,
                anim: {
                  enable: false,
                  speed: 40,
                  size_min: 0.1,
                  sync: false
                }
              },
              line_linked: {
                enable: true,
                distance: 150,
                color: '#ffffff',
                opacity: 0.4,
                width: 1
              },
              move: {
                enable: true,
                speed: 2,
                direction: 'none',
                random: true,
                straight: false,
                out_mode: 'out',
                bounce: false,
                attract: {
                  enable: false,
                  rotateX: 600,
                  rotateY: 1200
                }
              }
            },
            interactivity: {
              detect_on: 'canvas',
              events: {
                onhover: {
                  enable: true,
                  mode: 'grab'
                },
                onclick: {
                  enable: true,
                  mode: 'push'
                },
                resize: true
              },
              modes: {
                grab: {
                  distance: 140,
                  line_linked: {
                    opacity: 1
                  }
                },
                bubble: {
                  distance: 400,
                  size: 40,
                  duration: 2,
                  opacity: 8,
                  speed: 3
                },
                repulse: {
                  distance: 200,
                  duration: 0.4
                },
                push: {
                  particles_nb: 4
                },
                remove: {
                  particles_nb: 2
                }
              }
            },
            retina_detect: true
            });
          }
        }, 500);
      }).catch((error) => {
        console.error('Failed to load particles.js:', error);
      });
    });

    onBeforeUnmount(() => {
      // Cleanup particles if needed
      if (particlesInstance) {
        // particles.js doesn't have a direct destroy method, but canvas will be removed with component
      }
    });

    return {
      isCozeLoaded,
      isAdminDashboard,
    };
  },
});
</script>
<style scoped>
/* Global Variables */
:root {
    --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    --secondary-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    --accent-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
    --shadow-sm: 0 2px 8px rgba(0, 0, 0, 0.08);
    --shadow-md: 0 4px 16px rgba(0, 0, 0, 0.12);
    --shadow-lg: 0 8px 32px rgba(0, 0, 0, 0.16);
    --shadow-xl: 0 16px 48px rgba(0, 0, 0, 0.2);
    --border-radius: 20px;
    --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

/* Side Decorative Effects */
.side-decorations {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    pointer-events: none;
    z-index: 0;
    overflow: hidden;
    contain: layout style paint;
    will-change: auto;
}

.decoration-left,
.decoration-right {
    position: absolute;
    top: 0;
    width: 50%;
    height: 100%;
}

.decoration-left {
    left: 0;
}

.decoration-right {
    right: 0;
}

/* Floating Shapes - Optimized */
.floating-shape {
    position: absolute;
    border-radius: 50%;
    opacity: 0.12;
    filter: blur(45px);
    animation: floatShapeSimple 25s ease-in-out infinite;
    will-change: auto;
    transform: translateZ(0);
    contain: layout style paint;
}

.shape-1 {
    width: 350px;
    height: 350px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    top: 10%;
    left: -10%;
    animation: floatShapeSimple 25s ease-in-out infinite;
}

.shape-4 {
    width: 350px;
    height: 350px;
    background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
    top: 15%;
    right: -8%;
    animation: floatShapeSimple 27s ease-in-out infinite;
    animation-delay: 3s;
}

@keyframes floatShapeSimple {
    0%, 100% {
        transform: translate(0, 0) scale(1);
        opacity: 0.12;
    }
    50% {
        transform: translate(40px, -30px) scale(1.08);
        opacity: 0.15;
    }
}

/* Gradient Orbs - Optimized */
.gradient-orb {
    position: absolute;
    border-radius: 50%;
    opacity: 0.15;
    filter: blur(55px);
    will-change: auto;
    transform: translateZ(0);
    contain: layout style paint;
}

.orb-1 {
    width: 450px;
    height: 450px;
    background: radial-gradient(circle, #667eea 0%, transparent 70%);
    top: 20%;
    left: -15%;
    animation: pulseOrbSimple 22s ease-in-out infinite;
}

.orb-3 {
    width: 450px;
    height: 450px;
    background: radial-gradient(circle, #764ba2 0%, transparent 70%);
    top: 25%;
    right: -12%;
    animation: pulseOrbSimple 24s ease-in-out infinite;
    animation-delay: 2s;
}

@keyframes pulseOrbSimple {
    0%, 100% {
        transform: translate(0, 0) scale(1);
        opacity: 0.15;
    }
    50% {
        transform: translate(30px, -20px) scale(1.1);
        opacity: 0.18;
    }
}

/* Particles - Removed for better performance */

/* Scroll Images - Removed for better performance */

/* Geometric Pattern Border - Optimized */
.geometric-pattern {
    position: absolute;
    width: 200px;
    height: 100%;
    top: 0;
    pointer-events: none;
    opacity: 0.2;
    z-index: 1;
    contain: layout style paint;
    will-change: auto;
}

.pattern-left {
    left: 0;
    background-image: 
        radial-gradient(circle at 60px 60px, #667eea 2px, transparent 2px),
        radial-gradient(circle at 120px 120px, #667eea 2px, transparent 2px),
        linear-gradient(0deg, transparent calc(60px - 0.5px), #667eea calc(60px - 0.5px), #667eea calc(60px + 0.5px), transparent calc(60px + 0.5px)),
        linear-gradient(90deg, transparent calc(60px - 0.5px), #667eea calc(60px - 0.5px), #667eea calc(60px + 0.5px), transparent calc(60px + 0.5px));
    background-size: 200px 200px;
    background-position: 0 0;
    background-repeat: repeat-y;
    mask-image: linear-gradient(to right, rgba(0,0,0,0.8) 0%, rgba(0,0,0,0.4) 50%, rgba(0,0,0,0) 100%);
    -webkit-mask-image: linear-gradient(to right, rgba(0,0,0,0.8) 0%, rgba(0,0,0,0.4) 50%, rgba(0,0,0,0) 100%);
}

.pattern-right {
    right: 0;
    background-image: 
        radial-gradient(circle at 60px 60px, #764ba2 2px, transparent 2px),
        radial-gradient(circle at 120px 120px, #764ba2 2px, transparent 2px),
        linear-gradient(0deg, transparent calc(60px - 0.5px), #764ba2 calc(60px - 0.5px), #764ba2 calc(60px + 0.5px), transparent calc(60px + 0.5px)),
        linear-gradient(90deg, transparent calc(60px - 0.5px), #764ba2 calc(60px - 0.5px), #764ba2 calc(60px + 0.5px), transparent calc(60px + 0.5px));
    background-size: 200px 200px;
    background-position: 0 0;
    background-repeat: repeat-y;
    mask-image: linear-gradient(to left, rgba(0,0,0,0.8) 0%, rgba(0,0,0,0.4) 50%, rgba(0,0,0,0) 100%);
    -webkit-mask-image: linear-gradient(to left, rgba(0,0,0,0.8) 0%, rgba(0,0,0,0.4) 50%, rgba(0,0,0,0) 100%);
}

/* Hero Section */
.hero-section {
    margin-bottom: 4rem;
    position: relative;
    padding: 2.5rem 0;
    z-index: 2;
}

.hero-section::before {
    content: '';
    position: absolute;
    top: -50px;
    left: -50px;
    right: -50px;
    bottom: -50px;
    background: linear-gradient(135deg, rgba(102, 126, 234, 0.03) 0%, rgba(118, 75, 162, 0.03) 50%, rgba(255, 107, 107, 0.015) 100%);
    border-radius: 30px;
    z-index: -1;
    will-change: auto;
}

.hero-carousel {
    border-radius: var(--border-radius);
    overflow: hidden;
    box-shadow: var(--shadow-xl);
    position: relative;
    border: 1px solid rgba(255, 255, 255, 0.1);
    transition: box-shadow 0.3s ease, transform 0.3s ease;
    contain: layout style paint;
}

.hero-carousel:hover {
    box-shadow: 0 20px 60px rgba(102, 126, 234, 0.3);
    transform: translateY(-2px);
}

.hero-slide {
    position: relative;
    height: 480px;
    overflow: hidden;
}

.hero-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.4s ease;
    transform: translateZ(0);
    will-change: auto;
    contain: layout style paint;
}

.hero-slide:hover .hero-image {
    transform: scale(1.03);
}

.hero-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(135deg, rgba(0, 0, 0, 0.4) 0%, rgba(0, 0, 0, 0.2) 50%, rgba(102, 126, 234, 0.15) 100%);
    display: flex;
    align-items: center;
    justify-content: center;
}

.hero-content {
    text-align: center;
    color: white;
    z-index: 3;
    position: relative;
    animation: contentFadeIn 0.8s ease-out;
    padding: 2rem;
}

@keyframes contentFadeIn {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.hero-title {
    font-size: 3.5rem;
    font-weight: 800;
    margin-bottom: 1rem;
    text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.5);
    color: #ffffff;
    line-height: 1.2;
    letter-spacing: -0.5px;
}

.hero-subtitle {
    font-size: 1.25rem;
    margin-bottom: 2rem;
    text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.5);
    font-weight: 400;
    opacity: 0.95;
    letter-spacing: 0.5px;
}

.hero-btn {
    padding: 16px 36px;
    border-radius: 50px;
    font-weight: 600;
    font-size: 1rem;
    letter-spacing: 0.5px;
    transition: var(--transition);
    box-shadow: var(--shadow-lg);
    background: var(--primary-gradient);
    border: none;
    color: white;
    position: relative;
    overflow: hidden;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
}

.hero-btn::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
    transition: left 0.6s;
}

.hero-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 40px rgba(102, 126, 234, 0.5);
}

.hero-btn:hover::before {
    left: 100%;
}

.hero-btn:active {
    transform: translateY(-1px);
}

.hero-btn i {
    transition: transform 0.3s ease;
}

.hero-btn:hover i {
    transform: translateX(4px);
}

.hero-sidebar {
    display: flex;
    flex-direction: column;
    gap: 1rem;
    height: 100%;
}

.sidebar-card {
    border-radius: var(--border-radius);
    overflow: hidden;
    box-shadow: var(--shadow-md);
    transition: var(--transition);
    flex: 1;
    background: white;
}

.sidebar-card:hover {
    transform: translateY(-8px);
    box-shadow: var(--shadow-lg);
}

.sidebar-image {
    position: relative;
    height: 220px;
    overflow: hidden;
}

.sidebar-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
}

.sidebar-card:hover .sidebar-image img {
    transform: scale(1.1);
}

.sidebar-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(135deg, rgba(0, 0, 0, 0.6) 0%, rgba(0, 0, 0, 0.4) 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.25s ease;
}

.sidebar-card:hover .sidebar-overlay {
    opacity: 1;
}

.sidebar-content {
    text-align: center;
    color: white;
    padding: 1rem;
}

.sidebar-content h5 {
    font-weight: 700;
    margin-bottom: 0.5rem;
    font-size: 1.1rem;
}

.sidebar-discount {
    margin: 0;
    font-size: 0.95rem;
    font-weight: 500;
    color: #ffd700;
}

/* Section Headers */
.section-header {
    margin-bottom: 2.5rem;
}

.section-title {
    font-size: 2.25rem;
    font-weight: 800;
    margin-bottom: 0.75rem;
    color: #1a1a1a;
    letter-spacing: -0.5px;
    display: flex;
    align-items: center;
}

.section-title i {
    font-size: 1.8rem;
}

.section-subtitle {
    color: #6b7280;
    font-size: 1.05rem;
    margin: 0;
    font-weight: 400;
    letter-spacing: 0.2px;
}

.view-all-btn {
    color: #667eea;
    text-decoration: none;
    font-weight: 600;
    font-size: 1rem;
    transition: var(--transition);
    display: inline-flex;
    align-items: center;
    padding: 0.5rem 1rem;
    border-radius: 8px;
}

.view-all-btn:hover {
    color: #764ba2;
    background: rgba(102, 126, 234, 0.1);
    text-decoration: none;
    transform: translateX(4px);
}

.view-all-btn i {
    transition: transform 0.3s ease;
}

.view-all-btn:hover i {
    transform: translateX(4px);
}

/* Categories Section */
.categories-section {
    background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 50%, #e2e8f0 100%);
    padding: 4rem 0;
    border-radius: var(--border-radius);
    position: relative;
    overflow: hidden;
    margin: 2rem 0;
    z-index: 2;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
    contain: layout style paint;
}

.categories-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
    gap: 1.5rem;
    margin-top: 2rem;
    position: relative;
    z-index: 1;
}

.category-item {
    transition: var(--transition);
}

.category-item:hover {
    transform: translateY(-8px);
}

.category-link {
    text-decoration: none;
    color: inherit;
    display: block;
    height: 100%;
    cursor: pointer;
}

.category-link:visited,
.category-link:link,
.category-link:hover,
.category-link:active {
    text-decoration: none;
    color: inherit;
}

.category-card {
    background: white;
    border-radius: var(--border-radius);
    padding: 2rem 1.5rem;
    text-align: center;
    box-shadow: var(--shadow-md);
    transition: transform 0.25s ease, box-shadow 0.25s ease;
    height: 100%;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    position: relative;
    overflow: hidden;
    border: 1px solid rgba(0, 0, 0, 0.05);
    transform: translateZ(0);
    will-change: auto;
    contain: layout style paint;
}

.category-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: var(--primary-gradient);
    opacity: 0;
    transition: opacity 0.3s ease;
}

.category-card:hover {
    box-shadow: var(--shadow-xl);
    transform: translateY(-6px) translateZ(0);
    border-color: rgba(102, 126, 234, 0.2);
}

.category-card:hover::before {
    opacity: 0.05;
}

.category-icon {
    font-size: 3rem;
    margin-bottom: 1rem;
    color: #667eea;
    transition: var(--transition);
    position: relative;
    z-index: 2;
}

.category-card:hover .category-icon {
    transform: scale(1.15) rotate(5deg);
    color: #764ba2;
}

.category-name {
    font-weight: 600;
    color: #1a1a1a;
    font-size: 0.95rem;
    position: relative;
    z-index: 2;
    transition: color 0.3s ease;
    line-height: 1.4;
}

.category-card:hover .category-name {
    color: #667eea;
}

/* Products Grid */
.products-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
    gap: 1.75rem;
    margin-top: 2rem;
}

.product-card {
    background: white;
    border-radius: var(--border-radius);
    overflow: hidden;
    box-shadow: var(--shadow-md);
    transition: transform 0.25s ease, box-shadow 0.25s ease;
    text-decoration: none;
    color: inherit;
    display: flex;
    flex-direction: column;
    cursor: pointer;
    position: relative;
    border: 1px solid rgba(0, 0, 0, 0.05);
    transform: translateZ(0);
    will-change: auto;
    contain: layout style paint;
}

.product-card:visited,
.product-card:link,
.product-card:hover,
.product-card:active {
    text-decoration: none;
    color: inherit;
}

.product-card:hover {
    transform: translateY(-6px) translateZ(0);
    box-shadow: var(--shadow-xl);
    border-color: rgba(102, 126, 234, 0.2);
}

.product-image-wrapper {
    position: relative;
    height: 240px;
    overflow: hidden;
    background: #f8f9fa;
    display: flex;
    align-items: center;
    justify-content: center;
}

.product-image {
    width: 100%;
    height: 100%;
    object-fit: contain;
    transition: transform 0.25s ease;
    padding: 1rem;
    transform: translateZ(0);
    will-change: auto;
    contain: layout style paint;
}

.product-card:hover .product-image {
    transform: scale(1.03);
}

.product-badge {
    position: absolute;
    top: 12px;
    right: 12px;
    z-index: 2;
}

.product-badge .badge {
    font-size: 0.75rem;
    padding: 0.4rem 0.75rem;
    font-weight: 600;
    border-radius: 20px;
    box-shadow: var(--shadow-sm);
}

.product-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.6);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.25s ease;
}

.product-card:hover .product-overlay {
    opacity: 1;
}

.quick-view-btn {
    border-radius: 25px;
    padding: 10px 24px;
    font-weight: 600;
    font-size: 0.875rem;
    background: var(--primary-gradient);
    border: none;
    color: white;
    transition: var(--transition);
    box-shadow: var(--shadow-md);
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
}

.quick-view-btn:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-lg);
}

.quick-view-btn i {
    transition: transform 0.3s ease;
}

.quick-view-btn:hover i {
    transform: scale(1.1);
}

.product-info {
    padding: 1.5rem;
    flex: 1;
    display: flex;
    flex-direction: column;
}

.product-title {
    margin-bottom: 0.75rem;
    line-height: 1.5;
    flex: 1;
}

.product-title a {
    color: #1a1a1a;
    text-decoration: none;
    font-weight: 600;
    font-size: 0.95rem;
    transition: color 0.3s ease;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.product-title a:hover {
    color: #667eea;
    text-decoration: none;
}

.product-rating {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 1rem;
}

.stars {
    display: flex;
    gap: 3px;
    font-size: 0.85rem;
}

.rating-text {
    font-size: 0.85rem;
    color: #6b7280;
    font-weight: 500;
}

.product-price {
    display: flex;
    align-items: baseline;
    gap: 0.75rem;
    margin-top: auto;
}

.old-price {
    text-decoration: line-through;
    color: #9ca3af;
    font-size: 0.875rem;
    font-weight: 500;
}

.new-price {
    color: #dc2626;
    font-weight: 700;
    font-size: 1.15rem;
}

/* Flash Sale Section */
.flash-sale-section {
    position: relative;
    z-index: 2;
}

/* Featured Products Section */
.featured-products-section {
    position: relative;
    z-index: 2;
}

/* New Products Section */
.new-products-section {
    position: relative;
    z-index: 2;
}

/* Banner Section */
.banner-section {
    margin: 2.5rem 0;
    position: relative;
    z-index: 2;
}

.banner-carousel {
    border-radius: var(--border-radius);
    overflow: hidden;
    box-shadow: var(--shadow-lg);
    transition: var(--transition);
    position: relative;
}

.banner-carousel:hover {
    box-shadow: var(--shadow-xl);
}

.particles-container {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 220px;
    z-index: 1;
    pointer-events: none;
    border-radius: var(--border-radius);
    overflow: hidden;
}

.particles-container canvas {
    position: absolute;
    top: 0;
    left: 0;
    width: 100% !important;
    height: 100% !important;
}

.banner-slide {
    position: relative;
    height: 220px;
    overflow: hidden;
}

#particles-banner {
    position: absolute;
    width: 100%;
    height: 100%;
    top: 0;
    left: 0;
    z-index: 1;
    background-color: transparent;
}

.banner-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.6s ease;
    position: relative;
    z-index: 0;
}

.banner-carousel:hover .banner-image {
    transform: scale(1.05);
}

.banner-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(135deg, rgba(0, 0, 0, 0.5) 0%, rgba(0, 0, 0, 0.3) 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 2;
}

.banner-content {
    text-align: center;
    color: white;
    padding: 1.5rem;
}

.banner-title {
    font-size: 2rem;
    font-weight: 700;
    margin-bottom: 0.5rem;
    text-shadow: 2px 2px 6px rgba(0, 0, 0, 0.5);
    letter-spacing: -0.5px;
}

.banner-text {
    font-size: 1.1rem;
    text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.5);
    font-weight: 400;
}

/* Promo Banner */
.promo-banner {
    margin: 3rem 0;
}

.promo-banner-wrapper {
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
}

.promo-image {
    width: 100%;
    height: auto;
    display: block;
}

/* Global Styles */
.homepage-container {
    position: relative;
    overflow-x: hidden;
    background: #ffffff;
    z-index: 1;
    contain: layout style;
}

.homepage-container > * {
    position: relative;
    z-index: 1;
}

.homepage-container::before {
    content: '';
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, rgba(102, 126, 234, 0.01) 0%, rgba(118, 75, 162, 0.01) 50%, rgba(255, 107, 107, 0.005) 100%);
    z-index: 0;
    pointer-events: none;
    will-change: auto;
}

/* Responsive Design */
@media (max-width: 992px) {
    .floating-shape,
    .gradient-orb {
        opacity: 0.1;
        filter: blur(50px);
    }
    
    .shape-1, .shape-4 {
        width: 300px;
        height: 300px;
    }
    
    .orb-1, .orb-3 {
        width: 350px;
        height: 350px;
    }
    
    .geometric-pattern {
        width: 180px;
        opacity: 0.25;
    }
    
    .hero-slide {
        height: 400px;
    }
    
    .hero-title {
        font-size: 2.5rem;
    }
    
    .hero-subtitle {
        font-size: 1.1rem;
    }
}

@media (max-width: 768px) {
    .floating-shape,
    .gradient-orb {
        opacity: 0.08;
        filter: blur(60px);
    }
    
    .shape-1, .shape-4 {
        width: 250px;
        height: 250px;
    }
    
    .orb-1, .orb-3 {
        width: 300px;
        height: 300px;
    }
    
    .geometric-pattern {
        width: 150px;
        opacity: 0.2;
    }
    
    .hero-section {
        padding: 1.5rem 0;
    }
    
    .hero-slide {
        height: 350px;
    }
    
    .hero-title {
        font-size: 2rem;
    }
    
    .hero-subtitle {
        font-size: 1rem;
        margin-bottom: 1.5rem;
    }
    
    .hero-btn {
        padding: 14px 28px;
        font-size: 0.9rem;
    }
    
    .section-title {
        font-size: 1.75rem;
    }
    
    .section-subtitle {
        font-size: 0.95rem;
    }
    
    .categories-section {
        padding: 3rem 0;
    }
    
    .categories-grid {
        grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
        gap: 1.25rem;
    }
    
    .category-card {
        padding: 1.5rem 1rem;
    }
    
    .category-icon {
        font-size: 2.5rem;
    }
    
    .products-grid {
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 1.25rem;
    }
    
    .product-image-wrapper {
        height: 200px;
    }
    
    .banner-slide {
        height: 180px;
    }
    
    .banner-title {
        font-size: 1.5rem;
    }
    
    .banner-text {
        font-size: 1rem;
    }
}

@media (max-width: 576px) {
    .side-decorations {
        display: none;
    }
    
    .geometric-pattern {
        display: none;
    }
    
    .hero-slide {
        height: 280px;
    }
    
    .hero-title {
        font-size: 1.75rem;
    }
    
    .hero-subtitle {
        font-size: 0.9rem;
    }
    
    .hero-btn {
        padding: 12px 24px;
        font-size: 0.85rem;
    }
    
    .section-title {
        font-size: 1.5rem;
    }
    
    .categories-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 1rem;
    }
    
    .category-card {
        padding: 1.25rem 0.75rem;
    }
    
    .category-icon {
        font-size: 2rem;
        margin-bottom: 0.75rem;
    }
    
    .category-name {
        font-size: 0.85rem;
    }
    
    .products-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 1rem;
    }
    
    .product-image-wrapper {
        height: 160px;
    }
    
    .product-info {
        padding: 1rem;
    }
    
    .product-title a {
        font-size: 0.875rem;
    }
    
    .banner-slide {
        height: 150px;
    }
    
    .banner-title {
        font-size: 1.25rem;
    }
    
    .banner-text {
        font-size: 0.9rem;
    }
}

/* Enhanced Animations - Optimized */
.fade-in {
    animation: fadeIn 0.5s ease-out;
    will-change: auto;
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(15px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.slide-in-left {
    animation: slideInLeft 0.5s ease-out;
    will-change: auto;
}

@keyframes slideInLeft {
    from {
        opacity: 0;
        transform: translateX(-20px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

.slide-in-right {
    animation: slideInRight 0.5s ease-out;
    will-change: auto;
}

@keyframes slideInRight {
    from {
        opacity: 0;
        transform: translateX(20px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

/* Floating Animation */
@keyframes float {
    0%, 100% {
        transform: translateY(0px);
    }
    50% {
        transform: translateY(-10px);
    }
}

.floating {
    animation: float 3s ease-in-out infinite;
}

/* Pulse Animation */
@keyframes pulse {
    0% {
        transform: scale(1);
    }
    50% {
        transform: scale(1.05);
    }
    100% {
        transform: scale(1);
    }
}

.pulse {
    animation: pulse 2s ease-in-out infinite;
}

/* Shimmer Effect */
@keyframes shimmer {
    0% {
        background-position: -200px 0;
    }
    100% {
        background-position: calc(200px + 100%) 0;
    }
}

.shimmer {
    background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
    background-size: 200px 100%;
    animation: shimmer 1.5s infinite;
}

/* Scroll Animations */
.scroll-reveal {
    opacity: 0;
    transform: translateY(50px);
    transition: all 0.8s cubic-bezier(0.175, 0.885, 0.32, 1.275);
}

.scroll-reveal.revealed {
    opacity: 1;
    transform: translateY(0);
}

/* Parallax Effect */
.parallax {
    transform: translateZ(0);
    will-change: transform;
}

/* Glass Morphism */
.glass {
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
}

/* Neon Glow Effect */
.neon-glow {
    box-shadow: 0 0 5px rgba(102, 126, 234, 0.5),
                0 0 10px rgba(102, 126, 234, 0.3),
                0 0 15px rgba(102, 126, 234, 0.2);
}

.neon-glow:hover {
    box-shadow: 0 0 10px rgba(102, 126, 234, 0.8),
                0 0 20px rgba(102, 126, 234, 0.6),
                0 0 30px rgba(102, 126, 234, 0.4);
}

/* Magnetic Effect */
.magnetic {
    transition: transform 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
}

.magnetic:hover {
    transform: translateZ(10px);
}

/* Loading Skeleton */
.skeleton {
    background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
    background-size: 200% 100%;
    animation: loading 1.5s infinite;
}

@keyframes loading {
    0% {
        background-position: 200% 0;
    }
    100% {
        background-position: -200% 0;
    }
}

/* Coze Chatbot Position Adjustment */
/* Điều chỉnh vị trí chatbot Coze để không bị chèn với chatbot Gemini */
:deep([class*="coze"]),
:deep([id*="coze"]),
:deep(.coze-chat-widget),
:deep([data-coze]),
:deep([class*="Coze"]),
:deep([id*="Coze"]) {
    bottom: 120px !important;
    right: 20px !important;
    z-index: 9998 !important;
}

/* Fallback cho các selector khác của Coze */
:deep(iframe[src*="coze"]),
:deep(iframe[src*="Coze"]),
:deep(div[style*="position: fixed"]:not([class*="chatbox"]):not([class*="chatbox-wrapper"])) {
    bottom: 120px !important;
    right: 20px !important;
    z-index: 9998 !important;
}

/* Đảm bảo chatbot Gemini (chatbox-wrapper) luôn ở dưới và không bị ảnh hưởng */
:deep(.chatbox-wrapper) {
    z-index: 9999 !important;
    bottom: 20px !important;
    right: 20px !important;
}

/* Style cho các element có thể là Coze chatbot container */
:deep(div[style*="bottom: 20px"][style*="right"]:not([class*="chatbox"])) {
    bottom: 120px !important;
}
</style>